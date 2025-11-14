<?php

use Livewire\Volt\Component;
use App\Models\User;

new class extends Component {

    public string $name = '';
    public string $email = '';
    public ?string $current_password = null;
    public ?string $password = null;
    public ?string $password_confirmation = null;

    public function mount()
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        auth()->user()->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        session()->flash('success', 'Profile updated successfully.');
        $this->dispatch('profile-updated');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|same:password_confirmation',
        ]);

        if (!password_verify($this->current_password, auth()->user()->password)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        auth()->user()->update([
            'password' => bcrypt($this->password),
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);
        session()->flash('success', 'Password updated successfully.');
        $this->dispatch('password-updated');
    }

};
?>

<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>
</section>

<!-- Profile Update Form -->
<div>
    <form wire:submit.prevent="updateProfile" class="space-y-4">

        <!-- Name -->
        <div>
            <label class="text-sm">Name</label>
            <input type="text" wire:model="name" class="border rounded w-full px-3 py-2">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div>
            <label class="text-sm">Email</label>
            <input type="email" wire:model="email" class="border rounded w-full px-3 py-2">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Save
        </button>
    </form>
</div>

<!-- Password Update Section -->
<section class="mt-6 space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form wire:submit.prevent="updatePassword" class="space-y-4">

        <!-- Current Password -->
        <div>
            <label class="text-sm">Current Password</label>
            <input type="password" wire:model="current_password" class="border rounded w-full px-3 py-2">
            @error('current_password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- New Password -->
        <div>
            <label class="text-sm">New Password</label>
            <input type="password" wire:model="password" class="border rounded w-full px-3 py-2">
            @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="text-sm">Confirm Password</label>
            <input type="password" wire:model="password_confirmation" class="border rounded w-full px-3 py-2">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Update Password
        </button>

    </form>
</section>
