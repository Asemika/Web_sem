// Add an event listener to the registration form to handle its submission
document.querySelector('.registration-form').addEventListener('submit', function (e) {
    
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;


    if (password !== confirmPassword) {
        // If passwords don't match, prevent the form from being submitted
        e.preventDefault();
        document.getElementById('errorMessage').innerText = "Passwords do not match.";
        document.getElementById('errorMessage').style.color = "red";
    }
});
