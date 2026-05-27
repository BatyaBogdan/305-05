<div class="container">
    <h2 class="text-center">Формирование заявки</h2>
    <form action="user/add_request" method="post">
        <div class="mb-3">
            <label for="id_course" class="form-label">Наименование курса</label>
            <select name="id_course" class="form-select">
                <?php
                    foreach($courses as $row){
                        echo '<option value="'.$row['id_course'].'">'.$row['course_name'].'</option>';
                    }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="start_date" class="form-label">Дата начала обучения</label>
            <input type="date" class="form-control" name="start_date">
        </div>
        <div class="mb-3">
            <label for="type_pay" class="form-label">Тип оплаты</label>
            <select name="type_pay" class="form-select">
                <option value="Наличными">Наличными</option>
                <option value="Переводом по номеру телефона">Переводом по номеру телефона</option>
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Отправить</button>
        </div>
    </form>
</div>