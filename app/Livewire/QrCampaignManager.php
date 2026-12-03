<?php

namespace App\Livewire;

use App\Models\QrCampaign as QrCampaignModel;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Illuminate\Validation\Rule;

class QrCampaignManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.app', [
        'title' => 'QR Campaign Management',
    ])]

    public $search = '';
    public $showForm = false;
    public $showDelete = false;
    public $showQr = false;
    public $showRegs = false;
    public $regsData = [];
    public $regsCampaignName = '';
    public $campaignId = null;

    // QR state
    public $qrUrl = '';
    public $qrPrintUrl = '';
    public $qrName = '';

    // Form fields
    public $name = '';
    public $slug = '';
    public $description = '';
    public $status = 'active';
    public $starts_at = '';
    public $ends_at = '';
    public $max_registrations = '';
    public $allow_edit_existing = true;
    public $edit_window_days = QrCampaignModel::DEFAULT_EDIT_WINDOW_DAYS;
    public $show_downloads_for_active = false;
    public $isEdit = false;

    // ─── Tambah ────────────────────────────────────────────────────────

    public function openAddModal()
    {
        $this->reset([
            'name', 'slug', 'description', 'starts_at', 'ends_at',
            'max_registrations', 'show_downloads_for_active', 'edit_window_days', 'campaignId', 'isEdit',
        ]);
        $this->status = 'active';
        $this->allow_edit_existing = true;
        $this->resetValidation();
        $this->showForm = true;
    }

    public function setStatus(string $value)
    {
        if (!in_array($value, ['active', 'inactive'], true)) {
            return;
        }
        $this->status = $value;
    }

    public function cancelForm()
    {
        $this->showForm = false;
        $this->reset([
            'name', 'slug', 'description', 'starts_at', 'ends_at',
            'max_registrations', 'show_downloads_for_active', 'edit_window_days', 'campaignId', 'isEdit',
        ]);
        $this->resetValidation();
    }

    // ─── Edit ──────────────────────────────────────────────────────────

    public function edit($campaignId)
    {
        $campaign = QrCampaignModel::find($campaignId);
        if ($campaign) {
            $this->isEdit = true;
            $this->campaignId = $campaign->id;
            $this->name = $campaign->name;
            $this->slug = $campaign->slug;
            $this->description = $campaign->description;
            $this->status = $campaign->status;
            $this->starts_at = $campaign->starts_at?->format('Y-m-d\TH:i');
            $this->ends_at = $campaign->ends_at?->format('Y-m-d\TH:i');
            $this->max_registrations = $campaign->max_registrations;
            $this->allow_edit_existing = $campaign->allow_edit_existing;
            $this->edit_window_days = $campaign->edit_window_days;
            $this->show_downloads_for_active = $campaign->show_downloads_for_active;
            $this->resetValidation();
            $this->showForm = true;
        }
    }

    // ─── Save ──────────────────────────────────────────────────────────

    public function save()
    {
        $this->validate([
            'name' => 'required|string|min:3|max:255',
            'slug' => [
                'required', 'string', 'max:255',
                Rule::unique('qr_campaigns', 'slug')->ignore($this->campaignId),
            ],
            'status' => 'required|in:active,inactive,expired',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'max_registrations' => 'nullable|integer|min:1',
            'show_downloads_for_active' => 'boolean',
            'edit_window_days' => 'required|integer|min:1|max:65535',
        ], [
            'name.required' => 'Nama kampanye wajib diisi!',
            'slug.required' => 'Slug wajib diisi!',
            'edit_window_days.required' => 'Batas edit QR wajib diisi.',
            'edit_window_days.integer' => 'Batas edit QR harus berupa jumlah hari bulat.',
            'edit_window_days.min' => 'Batas edit QR minimal 1 hari.',
            'edit_window_days.max' => 'Batas edit QR maksimal 65535 hari.',
        ]);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description ?: null,
            'status' => $this->status,
            'starts_at' => $this->starts_at ?: null,
            'ends_at' => $this->ends_at ?: null,
            'max_registrations' => $this->max_registrations ?: null,
            'allow_edit_existing' => $this->allow_edit_existing,
            'edit_window_days' => $this->edit_window_days,
            'show_downloads_for_active' => $this->show_downloads_for_active,
        ];

        if ($this->isEdit && $this->campaignId) {
            $campaign = QrCampaignModel::find($this->campaignId);
            if ($campaign) {
                $campaign->update($data);
                session()->flash('message', 'Kampanye berhasil diperbarui.');
            }
        } else {
            QrCampaignModel::create($data);
            session()->flash('message', 'Kampanye berhasil dibuat.');
        }

        $this->showForm = false;
        $this->reset([
            'name', 'slug', 'description', 'starts_at', 'ends_at',
            'max_registrations', 'show_downloads_for_active', 'edit_window_days', 'campaignId', 'isEdit',
        ]);
        $this->resetValidation();
    }

    // ─── Hapus ─────────────────────────────────────────────────────────

    public function confirmDelete($campaignId)
    {
        $this->campaignId = $campaignId;
        $this->showDelete = true;
    }

    public function delete()
    {
        $campaign = QrCampaignModel::find($this->campaignId);
        if ($campaign) {
            $campaign->delete();
            session()->flash('message', 'Kampanye berhasil dihapus.');
        }
        $this->showDelete = false;
        $this->campaignId = null;
    }

    // ─── QR ────────────────────────────────────────────────────────────

    public function generateQr($campaignId)
    {
        $campaign = QrCampaignModel::find($campaignId);
        if ($campaign) {
            $this->campaignId = $campaign->id;
            $this->qrUrl = $campaign->getRegistrationUrl();
            $this->qrPrintUrl = route('qr-campaign.print', $campaign);
            $this->qrName = $campaign->name;
            $this->showQr = true;
        }
    }

    public function closeQr()
    {
        $this->showQr = false;
        $this->qrUrl = '';
        $this->qrPrintUrl = '';
        $this->qrName = '';
    }

    // ─── Registrasi Detail ─────────────────────────────────────────────

    public function showRegsFor($campaignId)
    {
        $campaign = QrCampaignModel::find($campaignId);
        if (!$campaign) return;

        $regs = \App\Models\RegistrationLog::where('qr_campaign_id', $campaignId)
            ->latest('submitted_at')
            ->get()
            ->map(fn ($r) => [
                'nrp'    => $r->nrp,
                'status' => $r->status,
                'ip'     => $r->ip_address,
                'time'   => $r->submitted_at ? \Illuminate\Support\Carbon::parse($r->submitted_at)->format('d M Y H:i') : '-',
            ]);

        $this->regsCampaignName = $campaign->name;
        $this->regsData = $regs->values();
        $this->showRegs = true;
    }

    public function closeRegs()
    {
        $this->showRegs = false;
        $this->regsData = [];
        $this->regsCampaignName = '';
    }

    public function render()
    {
        $query = QrCampaignModel::query()
            ->when($this->search, function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            })
            ->latest();

        return view('livewire.qr-campaign', [
            'campaigns' => $query->paginate(10),
        ]);
    }
}
