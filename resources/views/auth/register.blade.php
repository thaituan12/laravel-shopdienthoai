<x-guest-layout >
   <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Đăng ký</h1>
    </div>
    
    <form method="POST" action="{{ route('register') }}" autocomplete="off">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Tên')" />
            <x-text-input id="HoTen" class="block mt-1 w-full" type="text" name="HoTen" :value="old('HoTen')"  />
            <x-input-error :messages="$errors->get('HoTen')" class="mt-2" />
        </div>

        <!-- Address -->
        <div>
            <x-input-label for="address" :value="__('Địa Chỉ')" />
            <x-text-input id="DiaChi" class="block mt-1 w-full" type="text" name="DiaChi" :value="old('DiaChi')"  />
            <x-input-error :messages="$errors->get('DiaChi')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div>
            <x-input-label for="phone" :value="__('Số Điện Thoại')" />
            <x-text-input id="SDT" class="block mt-1 w-full" type="text" name="SDT" :value="old('SDT')"  />
            <x-input-error :messages="$errors->get('SDT')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Đăng Ký')" />
            <x-text-input id="email" class="block mt-1 w-full"  name="email" :value="old('email')" autocomplete="new-email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mật Khẩu')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"  />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Xác Nhận Mật Khẩu')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation"  />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Bạn đã có tài khoản?') }}
            </a>
            <x-danger-button class="ms-3">
                <a href="{{route('trangchu')}}">Về Trang Chủ</a>
            </x-danger-button>
            <x-primary-button class="ms-4">
                {{ __('Đăng ký') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>