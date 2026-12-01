<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class Users extends Component
{
    #[Layout('components.layouts.app', [
        'title' => 'Users',
    ])]

    public $users = [];
    public $showModal = false;
    public $showDeleteModal = false;
    public $search = '';
    public $filterStatus = 'all';
    public $editingId = null;

    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'user';
    public $is_active = true;

    // Pagination
    public $page = 1;
    public $perPage = 5;
    public $totalPages = 1;

    protected $listeners = [
        'refresh-users' => '$this->loadUsers()',
    ];

    public function mount()
    {
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $query = User::query();

        if ($this->search) {
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->orWhere('username', 'like', "%{$this->search}%")
            );
        }

        if ($this->filterStatus !== 'all') {
            $query->where('is_active', $this->filterStatus === 'active');
        }

        $total = (clone $query)->count();
        $this->users = $query->orderBy('created_at', 'desc')
            ->forPage($this->page, $this->perPage)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'username' => $user->username,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'email_verified_at' => $user->email_verified_at?->format('d M Y H:i'),
                    'last_login_at' => $user->last_login_at?->format('d M Y H:i'),
                    'created_at' => $user->created_at?->format('d M Y'),
                ];
            });

        $this->totalPages = max(1, ceil($total / $this->perPage));
    }

    public function searching()
    {
        $this->reset('page');
        $this->loadUsers();
    }

    public function filterStatusChanged($value)
    {
        $this->filterStatus = $value;
        $this->reset('page');
        $this->loadUsers();
    }

    public function paginate($page)
    {
        $this->page = $page;
        $this->loadUsers();
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    public function openEdit(int $id)
    {
        $user = User::findOrFail($id);
        $this->editingId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->is_active = $user->is_active;
        $this->password = '';
        $this->password_confirmation = '';
        $this->showModal = true;
    }

    public function save()
    {
        $isCreate = $this->editingId === null;

        // For create: password required; for edit: only if provided
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($this->editingId),
            ],
            'password' => [
                $isCreate ? 'required' : 'nullable',
                'string', 'min:8', 'confirmed',
            ],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'is_active' => ['boolean'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.in' => 'Role tidak valid.',
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => $this->is_active,
        ];

        if ($isCreate) {
            $base = Str::slug($this->name, '_');
            $username = $base;
            $suffix = '';
            while (User::where('username', $username)->exists()) {
                $suffix = $suffix ? (int)$suffix + 1 : (string)mt_rand(100, 999);
                $username = $base . '_' . $suffix;
            }
            $data['username'] = $username;
            $data['password'] = $this->password;

            $user = User::create($data);
            $user->guardAssignRole($this->role);
            session()->flash('success', 'User "' . $user->name . '" berhasil dibuat.');
        } else {
            $user = User::findOrFail($this->editingId);
            if ($this->password) {
                $user->update($data + ['password' => $this->password]);
            } else {
                $user->update($data);
            }
            $user->guardAssignRole($this->role);
            session()->flash('success', 'User "' . $user->name . '" berhasil diperbarui.');
        }

        $this->showModal = false;
        $this->resetForm();
        $this->loadUsers();
    }

    public function showDelete(int $id)
    {
        $this->editingId = $id;
        $this->showDeleteModal = true;
    }

    public function approve(int $id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => true]);
        session()->flash('success', 'User "' . $user->name . '" telah diaktifkan. User sekarang dapat login.');
        $this->loadUsers();
    }

    public function reject(int $id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => false]);
        session()->flash('success', 'User "' . $user->name . '" telah dinonaktifkan.');
        $this->loadUsers();
    }

    public function confirmDelete(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            session()->flash('error', 'Tidak dapat menghapus akun sendiri.');
            $this->showDeleteModal = false;
            return;
        }

        $user->delete();
        session()->flash('success', 'User "' . $user->name . '" berhasil dihapus.');
        $this->showDeleteModal = false;
        $this->loadUsers();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->role = 'user';
        $this->is_active = true;
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.users', [
            'title' => 'Users',
            'totalUsers' => User::count(),
            'activeUsers' => User::where('is_active', true)->count(),
            'pendingUsers' => User::where('is_active', false)->count(),
            'adminCount' => User::where('role', 'admin')->count(),
        ]);
    }
}
