<div class="p-20 flex flex-col gap-10 " >
    <a href="/login" wire:navigate class="cursor-pointer flex gap-3 items-center">
        <i class="fa-solid fa-chevron-left"></i>
        <span>{{ __('auth.backButton') }}</span>
    </a>
    <div>
        <h1 class="text-3xl font-semibold">{{ __('auth.titleForgot') }}</h1>
        <span class="text-sm text-grayColor">{{ __('auth.subForgot') }}</span>
    </div>
    <form class="flex flex-col gap-3" action="/otp">
        <label for="email" 
        class="flex flex-col-reverse py-1 px-2 border-2 border-grayColor rounded-lg focus-within:border-primary ">
            <input 
            type="email" 
            id="email" 
            class="w-full focus:outline-none peer"
            >
            <p class="text-xs font-semibold text-grayColor peer-focus:text-primary">{{ __('auth.email') }}</p>
        </label>
        <button class="bg-primary text-white py-2 rounded-lg" type="submit">Send OTP</button>
    </form>
</div>
