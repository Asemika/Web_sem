// Add an event listener to the reservation form to handle its submission
document.getElementById("reservation-form").addEventListener("submit", function (e) {
    
    e.preventDefault();
    

    console.log("Form submission initiated");

    // Create a new FormData object from the form, which contains all form input data
    const formData = new FormData(this);

    // Use fetch API to send the form data to the server
    fetch('../php/process_reservation.php', {
        method: 'POST',  
        body: formData  
    })
    .then(response => response.json())  // Convert the server response to JSON
    .then(data => {
        
        console.log('Server Response:', data);

       
        if (data.success) {
           
            window.location.href = data.redirectUrl;
        } else {
            // If the server indicates an error, alert the user with the message
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        // If there is a problem with the fetch request, log the error and alert the user
        console.error('Error:', error);
        alert('There was an error processing your reservation.');
    });
});
