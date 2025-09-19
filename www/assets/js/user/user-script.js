


// document.getElementById('loginForm').addEventListener('submit', function(event) {
//     event.preventDefault(); // Prevent the default form submission
    
//     // Get the email and password directly
//     const email = document.getElementById('email').value;
//     const password = document.getElementById('password').value;

//     // Create form data with email and password
//     const formData = new FormData();
//     formData.append('email', email);
//     formData.append('password', password);

//     // Send an AJAX request to the server
//     fetch('/api/login-circle', {
//         method: 'POST',
//         body: formData,
//         headers: {
//             'X-CSRF-TOKEN': '{{ csrf_token() }}' // Include CSRF token
//         }
//     })
//     .then(response => {
//         if (!response.ok) {
//             throw new Error('Network response was not ok');
//         }
//         return response.json();
//     })
//     .then(data => {
//         // Handle successful login response
//         console.log(data);
//         // Redirect or show a success message to the user
//     })
//     .catch(error => {
//         console.error('Error:', error);
//         // Handle error (e.g., display error message to the user)
//     });
// });

