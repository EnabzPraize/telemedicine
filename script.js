function bookAppointment() {
    fetch("book.php", {
        method: "POST",
        body: JSON.stringify({
            fullname: document.getElementById("fullname").value,
            age: document.getElementById("age").value,
            department: document.getElementById("department").value,
            symptoms: document.getElementById("symptoms").value
        })
    })
    .then(res => res.json())
    .then(data => {
        alert("Appointment Submitted!");
        loadHistory();
        loadWaiting();
    });
}

function loadHistory() {
    fetch("history.php")
    .then(res => res.json())
    .then(data => {
        let html = "";
        data.forEach(item => {
            html += `
                <p><b>${item.fullname}</b> - ${item.department}<br>
                ${item.symptoms}<br>
                Status: ${item.status}</p><hr>`;
        });
        document.getElementById("historyList").innerHTML = html;
    });
}

function loadWaiting() {
    fetch("waiting.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("waitingCount").innerText =
        "Patients waiting: " + data.total;
    });
}

function loadProfile() {
    fetch("profile.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("profileData").innerHTML =
        `<p>Name: ${data.fullname}</p><p>Age: ${data.age}</p>`;
    });
}

// auto load
loadHistory();
loadWaiting();
loadProfile();