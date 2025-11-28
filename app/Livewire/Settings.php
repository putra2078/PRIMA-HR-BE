<?php

namespace App\Livewire;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Settings extends Component
{
        public function render()
    {
        return view('livewire.settings');
    }

    public string $language;

    public function mount()
    {
        // Set default value dari session locale atau fallback ke 'en'
        $this->language = session('applocale', config('app.locale'));
    }

    public function updatedLanguage($value)
    {
        if (in_array($value, ['en', 'id'])) {
            App::setLocale($value);
            Session::put('applocale', $value);
        }

        // Optional: force refresh supaya semua teks berubah
        return redirect(request()->header('Referer') ?? '/');
    }
    
    public function setAppLocale($newLocale)
    {
        // Update .env APP_LOCALE value
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);
        $envContent = preg_replace('/^APP_LOCALE=.*$/m', "APP_LOCALE={$newLocale}", $envContent);
        file_put_contents($envPath, $envContent);

        // Update session and app locale
        App::setLocale($newLocale);
        Session::put('applocale', $newLocale);

        // Optional: refresh page
        return redirect(request()->header('Referer') ?? '/');
    }

}
