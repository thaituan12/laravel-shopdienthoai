<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Thông Tin Tài Khoản') }}
        </h2>
    </header>
@if (session('status'))
    <p class="text-green-600 dark:text-green-400 text-sm">
        {{ session('status') }}
    </p>
@endif
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Tên')" />
            <x-text-input id="HoTen" name="HoTen" type="text" class="mt-1 block w-full" :value="old('HoTen', $user->HoTen)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('HoTen')" />
        </div>

        <div>
            <x-input-label for="address" :value="__('Địa Chỉ')" />
            <x-text-input id="DiaChi" name="DiaChi" type="text" class="mt-1 block w-full" :value="old('DiaChi', $user->DiaChi)" required autofocus autocomplete="off" />
            <x-input-error class="mt-2" :messages="$errors->get('DiaChi')" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('Số Điện Thoại')" />
            <x-text-input id="SDT" name="SDT" type="text" class="mt-1 block w-full" :value="old('SDT', $user->SDT)" required autofocus autocomplete="phone" />
            <x-input-error class="mt-2" :messages="$errors->get('SDT')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Đăng Ký')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" readonly />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Lưu') }}</x-primary-button>
        </div>
    </form>
</section>