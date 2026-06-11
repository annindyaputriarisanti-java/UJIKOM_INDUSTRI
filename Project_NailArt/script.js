// REGISTER
const form = document.getElementById("registerForm");

if (form) {
    form.addEventListener("submit", function(e) {
        e.preventDefault();

        let nama = document.getElementById("nama").value;
        let email = document.getElementById("email").value;

        let tabel = document.getElementById("dataUser");

        tabel.innerHTML += `
            <tr>
                <td>${nama}</td>
                <td>${email}</td>
            </tr>
        `;

        form.reset();
    });
}


document.getElementById('login').addEventListener("submit", function(e) {
    e.preventDefault();

    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    if (username == "admin" && password == "123") {
        alert("Login Berhasil");
        window.location.href = "index.php";
    } else {
        alert("Username atau Password Salah");
    }
});
// LOGIN
// function login() {
// }