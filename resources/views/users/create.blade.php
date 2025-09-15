<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 50px;
        }
        .form-container {
            max-width: 500px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1>Cadastro de Usuário</h1>
            
            <form id="userForm">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script para processar o formulário e mostrar os dados em um alert -->
    <script>
        document.getElementById('userForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const xhr = new XMLHttpRequest();
            
            xhr.open('POST', '{{ route("user.store") }}', true);
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('input[name="_token"]').value);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');
            
            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    const data = JSON.parse(xhr.responseText);
                    // Mostrar os dados em um alert
                    if (data.success) {
                        alert(data.message + '\n\nNome: ' + data.name + '\nEmail: ' + data.email);
                    } else {
                        alert('Erro: ' + data.message);
                    }
                    
                    // Limpar o formulário
                    form.reset();
                } else {
                    console.error('Erro:', xhr.statusText);
                    try {
                        const errorData = JSON.parse(xhr.responseText);
                        alert(errorData.message || 'Ocorreu um erro ao processar o cadastro.');
                    } catch (e) {
                        alert('Ocorreu um erro ao processar o cadastro.');
                    }
                }
            };
            
            xhr.onerror = function() {
                console.error('Erro de rede');
                alert('Ocorreu um erro ao processar o cadastro. Verifique sua conexão.');
            };
            
            xhr.send(formData);
        });
    </script>
</body>
</html>