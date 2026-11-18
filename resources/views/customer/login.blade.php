@extends('layouts.app')

@section('content')
<style>
    .login-wrapper { font-family: 'Nunito', system-ui, sans-serif; color: #2B1D14; }
    .login-wrapper h1 { font-family: 'Fredoka', Nunito, sans-serif; margin: 0; font-weight: 600; }
    .login-card { background: #FFFDF9; border: 1px solid #EFE5D6; border-radius: 26px; box-shadow: 0 10px 26px rgba(74,51,38,0.07); }
    .login-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 58px; padding: 0 24px; border-radius: 999px; background: #4A3326; color: #FFF8EE; font: 800 16px Nunito, sans-serif; border: 0; cursor: pointer; width: 100%; box-shadow: 0 10px 22px rgba(74,51,38,0.25); }
    .login-btn:hover { background: #5E4232; }
    .login-input { flex-grow: 1; min-width: 0; min-height: 58px; padding: 0 18px; border-radius: 20px; border: 2px solid #E8DCCB; background: #FFFDF9; color: #2B1D14; font: 700 17px Nunito, sans-serif; }
    .login-input:focus { outline: none; border-color: #C8864A; box-shadow: 0 0 0 4px rgba(200,134,74,0.2); }
    .login-input::placeholder { color: #A8957F; }
</style>

<div class="login-wrapper" style="min-height: 100vh; padding: 56px 24px 32px; display: flex; flex-direction: column; gap: 28px; background: radial-gradient(120% 55% at 100% 0%, #F1DCC2 0%, rgba(241,220,194,0) 60%), radial-gradient(90% 45% at 0% 8%, #E3EDD5 0%, rgba(227,237,213,0) 60%), #FBF6EE;">
    
    <span style="width: 66px; height: 66px; border-radius: 22px; background: #4A3326; color: #FFF8EE; display: inline-flex; align-items: center; justify-content: center; transform: rotate(-6deg); box-shadow: 0 12px 26px rgba(74,51,38,0.35);">
        <svg aria-hidden="true" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"></path><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"></path><path d="M6 2v2M10 2v2M14 2v2"></path></svg>
    </span>
    
    <div style="display: flex; flex-direction: column; gap: 10px;">
        <h1 style="font-size: 36px; line-height: 1.15;">Sip, collect, <span style="color: #A0652F;">get treats</span></h1>
        <p style="margin: 0; color: #7A6656; font-size: 16px; font-weight: 600; line-height: 1.5;">Log in with your phone number to see your points and grab free goodies.</p>
    </div>
    
    <div class="login-card" style="padding: 20px; display: flex; flex-direction: column; gap: 14px;">
        <label for="phone" style="font-size: 14px; font-weight: 800; color: #4A3326;">Phone number</label>
        <div style="display: flex; gap: 8px;">
            <span style="min-height: 58px; padding: 0 14px; border-radius: 20px; background: #F3ECE1; display: inline-flex; align-items: center; gap: 6px; color: #4A3326; font-weight: 800;">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                +962
            </span>
            <input class="login-input" id="phone" type="tel" placeholder="7X XXX XXXX" autocomplete="tel">
        </div>
        
        <button type="button" class="login-btn" onclick="window.location.href='/'">
            Continue
            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
        </button>
    </div>
</div>
@endsection