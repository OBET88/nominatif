<?php

namespace App\Http\Controllers;

use App\Models\Personel;
use App\Models\QrCampaign;
use Barryvdh\DomPDF\Facade\Pdf;

class PersonelFormController extends Controller
{
    /**
     * Download PDF "Formulir Inti" untuk personel berdasarkan NRP + campaign token.
     * Dipanggil dari halaman registrasi publik (guest).
     * Cari Personel di DB; jika belum ada, generate dari form data di session.
     */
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

        if (! $campaign->isActive()) {
            abort(404, 'Kampanye ini tidak aktif.');
        }

        // Cari di DB dulu
        $personel = Personel::where('nrp', $nrp)
            ->with(['religion', 'maritalStatus', 'rank', 'position', 'actualDepartment', 'branch'])
            ->first();

        // Jika belum submit, generate dari session form data
        if (!$personel) {
            $sessionKey = 'qr_registration_' . $token . '_' . session()->getId();
            $sessionData = \Illuminate\Support\Facades\Session::get($sessionKey, []);

            if (empty($sessionData)) {
                abort(404, 'Data formulir tidak ditemukan. Lengkapi form terlebih dahulu.');
            }

            $personel = new Personel();
            foreach ($this->sessionFieldMap as $sessionKey => $modelField) {
                if (array_key_exists($sessionKey, $sessionData)) {
                    $personel->{$modelField} = $sessionData[$sessionKey];
                }
            }
            $personel->nrp = $nrp;

            $personel->setRelation('religion', \App\Models\Religions::find($sessionData['religion_id'] ?? null));
            $personel->setRelation('maritalStatus', \App\Models\MaritalStatus::find($sessionData['marital_status_id'] ?? null));
            $personel->setRelation('rank', \App\Models\Rank::find($sessionData['rank'] ?? null));
            $personel->setRelation('position', \App\Models\Position::find($sessionData['position'] ?? null));
            $personel->setRelation('actualDepartment', \App\Models\Department::find($sessionData['actual_department'] ?? null));
            $personel->setRelation('branch', \App\Models\Branch::find($sessionData['branch_id'] ?? null));

            $sessionPhoto = \Illuminate\Support\Facades\Session::get($sessionKey . '_photo');
            if ($sessionPhoto) {
                $personel->photo = $sessionPhoto;
            }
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
            $photoPath = storage_path('public/' . $personel->photo);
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
    protected function resolvePersonel(string $token, string $nrp, ?QrCampaign $campaign = null): Personel
    {
        $personel = Personel::where('nrp', $nrp)
            ->with(['religion', 'maritalStatus', 'rank', 'position', 'actualDepartment', 'branch'])
            ->first();

        if ($personel) {
            return $personel;
        }

        $sessionKey = 'qr_registration_' . $token . '_' . session()->getId();
        $sessionData = \Illuminate\Support\Facades\Session::get($sessionKey, []);

        if (empty($sessionData)) {
            abort(404, 'Data formulir tidak ditemukan. Lengkapi form terlebih dahulu.');
        }

        $personel = new Personel();
        foreach ($this->sessionFieldMap as $sk => $modelField) {
            if (array_key_exists($sk, $sessionData)) {
                $personel->{$modelField} = $sessionData[$sk];
            }
        }
        $personel->nrp = $nrp;

        $personel->setRelation('religion', \App\Models\Religions::find($sessionData['religion_id'] ?? null));
        $personel->setRelation('maritalStatus', \App\Models\MaritalStatus::find($sessionData['marital_status_id'] ?? $sessionData['marital_status'] ?? null));
        $personel->setRelation('rank', \App\Models\Rank::find($sessionData['rank'] ?? null));
        $personel->setRelation('position', \App\Models\Position::find($sessionData['position'] ?? null));
        $personel->setRelation('actualDepartment', \App\Models\Department::find($sessionData['actual_department'] ?? null));
        $personel->setRelation('branch', \App\Models\Branch::find($sessionData['branch_id'] ?? null));

        $sessionPhoto = \Illuminate\Support\Facades\Session::get($sessionKey . '_photo');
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
        if (!$campaign->isActive()) {
            abort(404, 'Kampanye tidak aktif.');
        }

        $personel = $this->resolvePersonel($token, $nrp, $campaign);

        // Nama istri dari model atau session
        $sessionKey = 'qr_registration_' . $token . '_' . session()->getId();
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
        if (!$campaign->isActive()) {
            abort(404, 'Kampanye tidak aktif.');
        }

        $personel = $this->resolvePersonel($token, $nrp, $campaign);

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
        if (!$campaign->isActive()) {
            abort(404, 'Kampanye tidak aktif.');
        }

        $personel = $this->resolvePersonel($token, $nrp, $campaign);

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
        if (!$campaign->isActive()) {
            abort(404, 'Kampanye tidak aktif.');
        }

        $personel = $this->resolvePersonel($token, $nrp, $campaign);

        return Pdf::loadView('pdfs.fakta-integritas', [
            'personel' => $personel,
            'campaign' => $campaign,
        ])->download('fakta-integritas-' . str_replace('/', '-', $nrp) . '.pdf');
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
