@extends('main')

<style>
    /* ... your existing styles ... */

    .iframe-container {
        position: relative;
        width: 100%;
        height: 80vh;
        background: #f8f9fc; /* Match CRM background */
    }

    /* Hide the iframe initially */
    #chatwootFrame {
        width: 100%;
        height: 100%;
        border: none;
        opacity: 0; 
        transition: opacity 0.5s ease;
    }

    /* Loading Overlay */
    #iframeLoader {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 10;
        background: white;
    }
</style>

@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            
            <div class="iframe-container">
                <div id="iframeLoader">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2">Connecting to Omnichannel...</p>
                </div>

                <iframe 
                    id="chatwootFrame" 
                    src="https://cyfcrm.cyfuture.cloud/chatwoot/app/auth/login">
                </iframe>
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>

<script>
    const iframe = document.getElementById('chatwootFrame');
    const loader = document.getElementById('iframeLoader');

    iframe.onload = function() {
        try {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            const emailField = iframeDoc.querySelector('[data-testid="email_input"]');

            if (emailField) {
                // AUTO-LOGIN LOGIC
                const credentials = {
                    email: "singhprakhar359@gmail.com",
                    password: "Feb@2025" 
                };

                const passwordField = iframeDoc.querySelector('[data-testid="password_input"]');
                const loginButton = iframeDoc.querySelector('[data-testid="submit_button"]');

                const setValue = (el, value) => {
                    const setter = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, "value").set;
                    setter.call(el, value);
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                };

                setValue(emailField, credentials.email);
                setValue(passwordField, credentials.password);

                setTimeout(() => {
                    if (loginButton) {
                        loginButton.click();
                        
                        // Wait for the dashboard to load before showing the iframe
                        // We check every 500ms if the email field is GONE (meaning login worked)
                        const checkLoginInterval = setInterval(() => {
                            try {
                                const stillOnLogin = iframe.contentWindow.document.querySelector('[data-testid="email_input"]');
                                if (!stillOnLogin) {
                                    clearInterval(checkLoginInterval);
                                    showDashboard();
                                }
                            } catch (e) {
                                // If we get a security error here, it usually means 
                                // the URL changed to the dashboard!
                                clearInterval(checkLoginInterval);
                                showDashboard();
                            }
                        }, 500);
                    }
                }, 100); 
            } else {
                // If no email field, we might already be logged in
                showDashboard();
            }
        } catch (e) {
            showDashboard(); // Show anyway if something goes wrong
        }
    };

    function showDashboard() {
        loader.style.display = 'none';
        iframe.style.opacity = '1';
    }
</script>
@endsection