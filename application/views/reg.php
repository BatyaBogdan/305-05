<div class="container">
    <h2 class="text-center">Регистрация</h2>
    <p class="text-center text-danger"><?php echo $this->session->flashdata('login');?></p>
    <form action="main/add_user" method="post">
        <div class="mb-3">
            <label for="fio" class="form-label">ФИО</label>
            <input type="text" name="fio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Номер телефона</label>
            <input type="tel" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="login" class="form-label">Логин</label>
            <input type="text" name="login" class="form-control" required minlength="6">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control" required minlength="8">
        </div>
        <div class="mb-3">
            <button class="btn btn-primary" type="submit">Зарегистрироваться</button>
        </div>
    </form>
</div>