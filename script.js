document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault(); // Stop form from reloading page

    let formData = new FormData(this);

    fetch("register.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(message => {

        // Clear previous messages
        document.getElementById("error").innerText = "";
        document.getElementById("success").innerText = "";

        // Check if message is success
        if (message.includes("Successful")) {
            document.getElementById("success").innerText = message;
        } else {
            document.getElementById("error").innerText = message;
        }
    });
});
