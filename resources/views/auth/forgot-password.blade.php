<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Đặt Lại Mật Khẩu</h1>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"  name="email" :value="old('email')"  />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-danger-button class="ms-3">
                <a href="{{route('trangchu')}}">Về Trang Chủ</a>
            </x-danger-button>
            <x-primary-button class="ms-3">
                {{ __('Gửi email') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
