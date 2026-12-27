<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="root.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <header>
        <div id="logo">
            <img src="src/book-icon.png">
            <h1>Books for All</h1>
        </div>
    </header>
    <main>
        <div id="login-box">
            <form name="login" method="POST" action="cadastro_process.php" id="register-form">

                Nome:
                <input type="text" name="name" id="name"
                    minlength="3" maxlength="100"
                    autocomplete="name" required>

                Email:
                <input type="email" name="email" id="email"
                    maxlength="75"
                    autocomplete="email" required>

                Senha:
                <input type="password" name="password" id="password"
                    minlength="4" maxlength="20"
                    autocomplete="new-password" required>

                Confirmar Senha:
                <input type="password" name="password_confirm" id="password_confirm"
                    minlength="4" maxlength="20"
                    autocomplete="new-password" required>

                <input type="submit" id="button" value="Realizar cadastro">

            </form>
        </div>
    </main>
    <footer>

    </footer>

    <script>
        const form = document.querySelector("#register-form");

        form.addEventListener("submit", function(event) {

            const name = document.querySelector("#name").value.trim();
            const email = document.querySelector("#email").value.trim();
            const password = document.querySelector("#password").value;
            const passwordConfirm = document.querySelector("#password_confirm").value;

            const regexName = /^[\p{L}\p{N}_]+(?:[ '-][\p{L}\p{N}_]+)*$/u;
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            const regexPassword = /^(?=.*[A-Za-z])(?=.*\d).{4,20}$/;

            let have_error = false;

            if (!regexName.test(name)) {
                have_error = true;
                alert("Nome inválido.");
            }

            if (!regexEmail.test(email)) {
                have_error = true;
                alert("Email inválido.");
            }

            if (!regexPassword.test(password)) {
                have_error = true;
                alert("A senha deve possuir entre 4 e 20 caracteres, pelo menos uma letra e um número.");
            }

            if (password !== passwordConfirm) {
                have_error = true;
                alert("As senhas não coincidem.");
            }

            if (have_error) {
                event.preventDefault();
            }

        });
    </script>
</body>
</html>