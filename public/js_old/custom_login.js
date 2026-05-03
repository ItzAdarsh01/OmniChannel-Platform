function showforgotDiv() 
{
    document.getElementById("forgotTab").style.display = "block";
    document.getElementById("loginTab").style.display = "none";
}
function showLoginDiv()
{
    document.getElementById("forgotTab").style.display = "none";
    document.getElementById("loginTab").style.display = "block";
}
    document.getElementById('loginForm').addEventListener('submit', function (e) {
        e.preventDefault();

        //localStorage.removeItem('auth_token');

        const email_or_username = document.getElementById('email_or_username').value;
        const password = document.getElementById('password').value;
        const captcha = document.getElementById('captcha').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const secretKey = "dgvcl@2025";
        const finalPassword = CryptoJS.AES.encrypt(
            CryptoJS.enc.Utf8.parse(password),
            CryptoJS.enc.Utf8.parse(secretKey),
            {
                mode: CryptoJS.mode.ECB,
                padding: CryptoJS.pad.Pkcs7
            }
        ).toString();

    fetch('api/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken, 
    },
    credentials: 'include',
    body: JSON.stringify({
        email_or_username: email_or_username,
        password: finalPassword,
        captcha: captcha,
        complaint_source:complaint_source
    }),
})
.then(response => {
   // console.log('Response:', response);  // Log the response object
    if (!response.ok) {
        return response.text().then(text => { // Get error response body if not OK
            throw new Error(text);  // Throw the error to be caught in the catch block
        });
    }
    return response.json();  // Proceed if the response is OK
})
.then(data => {
    // console.log(data); // Log the API response

    if (data.token) {
        // Store the token in localStorage or a cookie
        localStorage.setItem('auth_token', data.token);
        localStorage.setItem('user', JSON.stringify(data.user));
        // Redirect to the profile/dashboard after successful login
        if(data.user.role_id!=2 && data.user.role_id!=4)
        {
             const email = data.user.email ? data.user.email.trim() : "";
             const mobile = data.user.mobile_no ? data.user.mobile_no.trim() : "";
            if(email === "" || mobile === "")
            {
            window.location.href = '/profile';  // Redirect to the profile route
            }
            else{
                window.location.href = '/dashboard';  // Redirect to the dashboard route
            }
            
        }
        else
        {
              window.location.href = '/dashboard';  // Redirect to the dashboard route
        }
    } else {
        alert('Login failed');
    }
})
.catch(error => {
   // console.error('Error:', error);
    //alert(error.message); 
    let errorMessage = 'Something went wrong!';

    try {
        const parsedError = JSON.parse(error.message); // Try parsing JSON
        if (parsedError.message) {
            errorMessage = `Message - ${parsedError.message}`;
        }
    } catch (e) {
        errorMessage = `Message - ${error.message}`; // Fallback for non-JSON errors
    }

    alert(errorMessage); // Display the formatted message
});

    });

const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('password');

  togglePassword.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
  });