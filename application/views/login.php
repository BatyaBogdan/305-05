<div class="container">
    <h2 class="text-center">Авторизация</h2>
    <p class="text-center text-danger"><?php echo $this->session->flashdata('error');?></p>
    <p class="text-center">Еще не зарегистрированы? <a href="main/reg">Регистрация</a></p>
    <form action="main/auth" method="post">
        <div class="mb-3">
            <label for="login" class="form-label">Логин</label>
            <input type="text" name="login" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary" type="submit">Войти</button>
        </div>
    </form>
</div>