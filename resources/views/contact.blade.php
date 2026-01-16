@extends('layouts.app')

@section('title', 'Contact Us - HM Collection')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div class="card" style="padding: 3rem;">
        <h1 style="text-align: center; color: #667eea; margin-bottom: 2rem; font-size: 2.5rem;">Contact Us</h1>
        
        <div style="line-height: 1.8; color: #333; font-size: 1.1rem;">
            <p style="margin-bottom: 2rem; text-align: center;">
                Have a question or need assistance? We're here to help! Reach out to us through any of the following methods.
            </p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 0.5rem;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📧</div>
                    <h3 style="color: #667eea; margin-bottom: 0.5rem;">Email</h3>
                    <p style="color: #666;">info@hmcollection.com</p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 0.5rem;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📱</div>
                    <h3 style="color: #667eea; margin-bottom: 0.5rem;">Phone</h3>
                    <p style="color: #666;">+92 333 6278367</p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem; background: #f8f9fa; border-radius: 0.5rem;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📍</div>
                    <h3 style="color: #667eea; margin-bottom: 0.5rem;">Address</h3>
                    <p style="color: #666;">Lahore, Pakistan</p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <p style="margin-bottom: 1rem; font-weight: 500;">Quick contact via WhatsApp:</p>
            </div>
        </div>
    </div>
</div>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/923336278367" 
   target="_blank" 
   style="position: fixed; bottom: 30px; left: 30px; width: 60px; height: 60px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4); z-index: 1000; transition: transform 0.3s; text-decoration: none;"
   onmouseover="this.style.transform='scale(1.1)'"
   onmouseout="this.style.transform='scale(1)'">
    <svg width="32" height="32" viewBox="0 0 32 32" fill="white" xmlns="http://www.w3.org/2000/svg">
        <path d="M16 0C7.164 0 0 7.164 0 16c0 2.827.744 5.48 2.044 7.783L0 32l8.448-2.044C10.684 31.256 13.173 32 16 32c8.836 0 16-7.164 16-16S24.836 0 16 0zm0 29.333c-2.373 0-4.608-.624-6.555-1.715l-.48-.286-4.992 1.213 1.195-4.89-.32-.512A13.27 13.27 0 0 1 2.667 16C2.667 8.648 8.648 2.667 16 2.667S29.333 8.648 29.333 16 23.352 29.333 16 29.333zm7.189-10.19c-.395-.197-2.337-1.155-2.699-1.29-.362-.133-.625-.197-.888.197-.262.395-1.017 1.29-1.248 1.557-.23.263-.462.296-.858.098-.395-.197-1.67-.617-3.18-1.964-1.176-1.05-1.972-2.344-2.204-2.739-.23-.395-.025-.609.173-.804.178-.178.395-.462.592-.693.197-.23.263-.395.395-.658.132-.263.066-.494-.033-.693-.098-.197-.888-2.144-1.217-2.937-.32-.778-.645-.673-.888-.687-.23-.013-.494-.03-.758-.03s-.693.098-1.056.494c-.362.395-1.39 1.358-1.39 3.313 0 1.955 1.424 3.845 1.622 4.11.197.263 2.804 4.276 6.795 5.996.948.416 1.689.666 2.263.852.958.308 1.831.264 2.52.16.762-.115 2.337-.956 2.666-1.881.33-.925.33-1.718.23-1.881-.098-.164-.362-.263-.758-.46z"/>
    </svg>
</a>
@endsection
