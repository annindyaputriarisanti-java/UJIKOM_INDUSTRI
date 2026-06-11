<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container py-5">
    
        <h2 class="text-center mb-4">Form Register</h2>
    
        <div class="row justify-content-center">
    
            <div class="col-md-6">
    
                <form id="registerForm">
    
                    <div class="mb-3">
                        <label>Nama</label>
    
                        <input type="text"
                            id="nama"
                            class="form-control">
                    </div>
    
                    <div class="mb-3">
                        <label>Email</label>
    
                        <input type="email"
                            id="email"
                            class="form-control">
                    </div>
    
                    <button type="submit"
                        class="btn btn-danger">
                        Register
                    </button>
    
                </form>
    
            </div>
    
        </div>
    
        <h3 class="mt-5">Data User</h3>
    
        <table class="table table-bordered">
    
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                </tr>
            </thead>
    
            <tbody id="dataUser"></tbody>
    
        </table>
    
    </div>
    <script src="script.js"></script>
</body>
</html>
