document.getElementById("bookingForm").addEventListener("submit", function(event) {
    let admission =
    document.getElementById("admission").value.trim();
    let fullname = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let gender = document.getElementById("gender").value;
    let hostel = document.getElementById("hostel").value;
    let room = document.getElementById("room").value;

    let errorMessage = document.getElementById("errorMessage");

    if(admission === "" || fullname === "" || email ==="" || gender === "" || hostel === "" || room === "") {
        event.preventDefault();
        errorMessage.textContent = "All fields are required.";
        return;
    }
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        event.preventDefault();
        errorMessage.textContent = "Please enter a valid email address.";
        return;
    }
    errorMessage.textContent="";
});