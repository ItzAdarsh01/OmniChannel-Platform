@extends('main')

@section('dynamic_page')
<!-- Password Change Modal -->
 
<div id="changePasswordModal" class="modal" style="display:block;">
    <div class="modal-content">
        <h2>Change Your Password</h2>

        @if(session('success'))
            <script>
                // Close modal on success
                window.addEventListener('DOMContentLoaded', () => {
                    document.getElementById('changePasswordModal').style.display = 'none';
                    alert("{{ session('success') }}"); // Optional success alert
                });
            </script>
        @endif

        <form method="POST" action="{{ route('change-password.update') }}">
            @csrf

            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="password" required>
                @error('password') <span style="color:red">{{ $message }}</span> @enderror
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button  class="btn-submit" type="submit">Update Password</button>
        </form>
    </div>
</div>

<style>
    /* Basic modal background styling */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        opacity: 0;
        animation: fadeIn 0.3s forwards;
    }

    .modal-content {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        max-width: 450px;
        width: 100%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        animation: scaleUp 0.3s ease-out;
        max-width: 500px;
        margin: 16.75rem auto;
    }

    h2 {
        text-align: center;
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: #333;
    }

    /* Input fields styling */
    .input-group {
        margin-bottom: 15px;
    }

    .input-group label {
        display: block;
        font-size: 1rem;
        margin-bottom: 5px;
        color: #555;
    }

    .input-group input {
        width: 100%;
        padding: 10px;
        font-size: 1rem;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        transition: border-color 0.3s;
    }

    .input-group input:focus {
        border-color: #4CAF50;
    }

    .error {
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 5px;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background-color: #4CAF50;
        color: white;
        font-size: 1rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .btn-submit:hover {
        background-color: #45a049;
    }

    /* Fade and Scale animations */
    @keyframes fadeIn {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }

    @keyframes scaleUp {
        0% { transform: scale(0.9); }
        100% { transform: scale(1); }
    }
</style>
@endsection
