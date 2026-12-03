<?php

namespace App\Http\Controllers;

use App\Models\Personel;
use App\Models\Position;
use App\Models\QrCampaign;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PersonelFormController extends Controller
{
    /**
     * Allow-list field session yang boleh di-hydrate ke model Personel.
     * property_exists() di Eloquent selalu true (magic __get), jadi
     * session key yang ditamper bisa menyuntik field apa pun tanpa ini.
     */
    protected array $sessionFieldMap = [
        'name' => 'name',
        'email' => 'email',
        'phone' => 'phone',
        'address' => 'address',
        'place_of_birth' => 'place_of_birth',
        'date_of_birth' => 'date_of_birth',
        'religion_id' => 'religion_id',
        'marital_status_id' => 'marital_status_id',
        'gender_id' => 'gender_id',
        'blood_type' => 'blood_type',
        'children' => 'children',
        'spouse_name' => 'spouse_name',
        'marriage_certificate_number' => 'marriage_certificate_number',
        'father_name' => 'father_name',
        'mother_name' => 'mother_name',
        'nik' => 'nik',
        'npwp' => 'npwp',
        'no_bpjs' => 'no_bpjs',
        'korps' => 'korps',
        'branch_id' => 'branch_id',
        'date_of_joining' => 'date_of_joining',
        'rank' => 'rank_id',
        'position' => 'position_id',
        'actual_department' => 'actual_department_id',
    ];

    public function download($token, $nrp)
    {
        $campaign = QrCampaign::where('token', $token)->firstOrFail();

        $sessionKey = $campaign->registrationSessionKey();
        $receipt = Session::get($sessionKey . '_receipt', []);
        abort_unless((string) Session::get($sessionKey . '_nrp') === $nrp
            && ($receipt['expires'] ?? 0) > now()->timestamp, 404);

        $personel = Personel::whereKey($receipt['personel_id'])->where('nrp', $nrp)
            ->with(['religion', 'maritalStatus', 'rank', 'position', 'actualDepartment', 'branch'])
            ->firstOrFail();

        if (filled($personel->temporary_position)) {
            $personel->setRelation('position', new Position(['name' => $personel->temporary_position]));
        }

        $pdf = $this->buildPdf($personel, $campaign);

        $filename = 'formulir-inti-' . str_replace('/', '-', $nrp) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Cetak PDF "Formulir Inti" untuk admin (dengan auth).
     */
    public function print($nrp)
    {
        $personel = Personel::where('nrp', $nrp)
            ->with(['religion', 'maritalStatus', 'rank', 'position', 'actualDepartment', 'branch'])
            ->firstOrFail();

        $campaign = QrCampaign::where('allow_edit_existing', true)->first();

        $pdf = $this->buildPdf($personel, $campaign);

        $filename = 'formulir-inti-' . str_replace('/', '-', $nrp) . '.pdf';

        return $pdf->download($filename);
    }

    protected function buildPdf(Personel $personel, ?QrCampaign $campaign)
    {
        $photoPath = null;
        if ($personel->photo) {
            $photoPath = Storage::disk('public')->path($personel->photo);
        }

        $view = view('pdfs.formulir-inti', [
            'personel' => $personel,
            'campaign' => $campaign,
            'photoPath' => $photoPath,
        ]);

        return Pdf::loadView('pdfs.formulir-inti', [
            'personel' => $personel,
            'campaign' => $campaign,
            'photoPath' => $photoPath,
        ]);
    }

    /**
     * Resolve Personel dari DB atau session (untuk form registrasi publik).
     */
    protected function resolvePersonel(QrCampaign $campaign, string $nrp): Personel
    {
        $sessionKey = $campaign->registrationSessionKey();
        abort_unless((string) Session::get($sessionKey . '_nrp') === $nrp
            && (string) Session::get($sessionKey . '_review_ready') === $nrp, 404, 'Data formulir tidak ditemukan.');

        $draft = Session::get($sessionKey, []);
        abort_if(empty($draft), 404, 'Data formulir tidak ditemukan. Lengkapi form terlebih dahulu.');

        $personel = Personel::where('nrp', $nrp)->first();
        if ($personel) {
            abort_unless($campaign->canEditPersonel($personel), 404);
        } else {
            $personel = new Personel(['nrp' => $nrp]);
        }

        foreach ($this->sessionFieldMap as $sessionField => $modelField) {
            if (array_key_exists($sessionField, $draft)) {
                $personel->{$modelField} = $draft[$sessionField] === '' ? null : $draft[$sessionField];
            }
        }
        $personel->load(['religion', 'maritalStatus', 'rank', 'position', 'actualDepartment', 'branch']);

        $temporaryPosition = $draft['temporary_position'] ?? $personel->temporary_position;
        if (is_string($temporaryPosition) && trim($temporaryPosition) !== '') {
            $personel->setRelation('position', new Position(['name' => trim($temporaryPosition)]));
        }

        $sessionPhoto = Session::get($sessionKey . '_photo');
        if ($sessionPhoto) {
            $personel->photo = $sessionPhoto;
        }

        return $personel;
    }

    /**
     * Download PDF "KTA-K" (Kartu Tanda Anggota Keluarga) — guest, via campaign token + NRP.
     */
    public function downloadKtaK($token, $nrp)
    {
        $campaign = QrCampaign::where('token', $token)->firstOrFail();

        $personel = $this->resolveStepFivePersonel($campaign, $nrp);

        // Nama istri dari model atau session
        $sessionKey = $campaign->registrationSessionKey();
        $sessionData = \Illuminate\Support\Facades\Session::get($sessionKey, []);
        $namaIstri = $personel->spouse_name ?: ($sessionData['spouse_name'] ?? $sessionData['nama_istri'] ?? null);

        $pdf = Pdf::loadView('pdfs.kta-k', [
            'personel'  => $personel,
            'campaign'  => $campaign,
            'namaIstri' => $namaIstri,
        ]);

        return $pdf->download('kta-k-' . str_replace('/', '-', $nrp) . '.pdf');
    }

    /**
     * Download PDF "KTP TNI" (Kartu Tanda Prajurit) — guest, via campaign token + NRP.
     */
    public function downloadKtpTni($token, $nrp)
    {
        $campaign = QrCampaign::where('token', $token)->firstOrFail();

        $personel = $this->resolveStepFivePersonel($campaign, $nrp);

        $pdf = Pdf::loadView('pdfs.ktp-tni', [
            'personel' => $personel,
            'campaign' => $campaign,
        ]);

        return $pdf->download('ktp-tni-' . str_replace('/', '-', $nrp) . '.pdf');
    }

    /**
     * Download PDF "Form Ronda" — guest, via campaign token + NRP.
     */
    public function downloadFormRonda($token, $nrp)
    {
        $campaign = QrCampaign::where('token', $token)->firstOrFail();

        $personel = $this->resolveStepFivePersonel($campaign, $nrp);

        return Pdf::loadView('pdfs.form-ronda', [
            'personel' => $personel,
            'campaign' => $campaign,
        ])->download('form-ronda-' . str_replace('/', '-', $nrp) . '.pdf');
    }

    /**
     * Download PDF "Fakta Integritas" — guest, via campaign token + NRP.
     */
    public function downloadFaktaIntegritas($token, $nrp)
    {
        $campaign = QrCampaign::where('token', $token)->firstOrFail();

        $personel = $this->resolveStepFivePersonel($campaign, $nrp);

        return Pdf::loadView('pdfs.fakta-integritas', [
            'personel' => $personel,
            'campaign' => $campaign,
        ])->download('fakta-integritas-' . str_replace('/', '-', $nrp) . '.pdf');
    }

    protected function resolveStepFivePersonel(QrCampaign $campaign, string $nrp): Personel
    {
        abort_unless($campaign->isActive(), 404, 'Kampanye tidak aktif.');
        $personel = $this->resolvePersonel($campaign, $nrp);
        abort_unless($campaign->showsStepFiveDownloads($personel->is_status), 404);

        return $personel;
    }

    protected function buildPersonelDownloadName(Personel $personel, string $prefix, string $filePath, ?string $fallbackExtFrom = null): string
    {
        $prefixSlug = Str::slug($prefix, '_') ?: 'file';
        $nameSlug = Str::slug((string) ($personel->name ?: 'personel'), '_') ?: 'personel';
        $nrpSlug = preg_replace('/[^A-Za-z0-9_-]+/', '_', trim((string) $personel->nrp));
        $nrpSlug = trim((string) $nrpSlug, '_') ?: 'tanpa_nrp';

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        if ($ext === '' && $fallbackExtFrom) {
            $ext = strtolower(pathinfo($fallbackExtFrom, PATHINFO_EXTENSION));
        }

        return $prefixSlug . '_' . $nameSlug . '_' . $nrpSlug . ($ext !== '' ? '.' . $ext : '');
    }

    public function downloadStoredDocument(Personel $personel, int $document)
    {
        $document = $personel->documents()->findOrFail($document);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->file_path), 404);

        $filename = $this->buildPersonelDownloadName(
            $personel,
            $document->document_name ?: 'dokumen',
            $document->file_path,
            $document->original_name
        );

        return $disk->download($document->file_path, $filename);
    }

    public function downloadLegacyDocument(Personel $personel, string $column)
    {
        abort_unless(array_key_exists($column, Personel::LEGACY_DOCUMENT_COLUMNS) && $personel->{$column}, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($personel->{$column}), 404);

        $filename = $this->buildPersonelDownloadName(
            $personel,
            Personel::LEGACY_DOCUMENT_COLUMNS[$column],
            $personel->{$column}
        );

        return $disk->download($personel->{$column}, $filename);
    }

    public function downloadPhoto(Personel $personel)
    {
        $disk = Storage::disk('public');
        abort_unless($personel->photo && $disk->exists($personel->photo), 404);

        $filename = $this->buildPersonelDownloadName($personel, 'foto', $personel->photo);

        return $disk->download($personel->photo, $filename);
    }

    protected function findPersonelForAdmin(string $nrp): Personel
    {
        return Personel::where('nrp', $nrp)
            ->with(['religion', 'maritalStatus', 'rank', 'position', 'actualDepartment', 'branch'])
            ->firstOrFail();
    }

    public function printKtaK($nrp)
    {
        $personel = $this->findPersonelForAdmin($nrp);

        return Pdf::loadView('pdfs.kta-k', [
            'personel' => $personel,
            'campaign' => null,
            'namaIstri' => $personel->spouse_name,
        ])->download('kta-k-' . str_replace('/', '-', $nrp) . '.pdf');
    }

    public function printKtpTni($nrp)
    {
        $personel = $this->findPersonelForAdmin($nrp);

        return Pdf::loadView('pdfs.ktp-tni', [
            'personel' => $personel,
            'campaign' => null,
        ])->download('ktp-tni-' . str_replace('/', '-', $nrp) . '.pdf');
    }

    public function printFormRonda($nrp)
    {
        $personel = $this->findPersonelForAdmin($nrp);

        return Pdf::loadView('pdfs.form-ronda', [
            'personel' => $personel,
            'campaign' => null,
        ])->download('form-ronda-' . str_replace('/', '-', $nrp) . '.pdf');
    }

    public function printFaktaIntegritas($nrp)
    {
        $personel = $this->findPersonelForAdmin($nrp);

        return Pdf::loadView('pdfs.fakta-integritas', [
            'personel' => $personel,
            'campaign' => null,
        ])->download('fakta-integritas-' . str_replace('/', '-', $nrp) . '.pdf');
    }
}
