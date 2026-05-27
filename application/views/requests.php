<div class="container">
    <h2 class="text-center">Добро пожаловать, <?php echo $this->session->userdata('fio'); ?>!</h2>
    <form action="admin/requests" method="post">
        <div class="row g-2">
            <div class="col-auto">
                <label for="id_course" class="col-form-label">По курсу</label>
                <select name="id_course" class="form-select">
                    <option value="">Все</option>
                    <?php
                    foreach ($courses as $row) {
                        echo '<option value="' . $row['id_course'] . '">' . $row['course_name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-auto">
                <label for="id_user" class="col-form-label">По имени</label>
                <select name="id_user" class="form-select">
                    <option value="">Все</option>
                    <?php
                    foreach ($users as $row) {
                        echo '<option value="' . $row['id_user'] . '">' . $row['fio'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-auto">
                <label for="status" class="col-form-label">По статусу</label>
                <select name="status" class="form-select">
                    <option value="">Все</option>
                    <option value="Новая">Новая</option>
                    <option value="Идет обучение">Идет обучение</option>
                    <option value="Обучение завершено">Обучение завершено</option>
                </select>
            </div>
            <div class="col-auto d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Обновить</button>
            </div>
        </div>
    </form>
    <table class="table">
        <tr>
            <th>№</th>
            <th>ФИО</th>
            <th>Дата заявки</th>
            <th>Наименование курса</th>
            <th>Дата начала обучения</th>
            <th>Тип оплаты</th>
            <th>Отзыв</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
        <?php
        foreach ($requests as $row) {
            if ($row['status'] == 'Новая') {
                $edit = '<form action="admin/accept" method="post">
                    <input type="hidden" name="id_request" value="' . $row['id_request'] . '">
                    <button type="submit" class="btn btn-success">Принять</button>
                    </form>';
            } else if ($row['status'] == 'Идет обучение') {
                $edit = '<form action="admin/end" method="post">
                    <input type="hidden" name="id_request" value="' . $row['id_request'] . '">
                    <button type="submit" class="btn btn-danger">Завершить</button>
                    </form>';
            } else {
                $edit = '';
            }
            echo '<tr>
                <td>' . $row['id_request'] . '</td>
                <td>' . $row['fio'] . '</td>
                <td>' . $row['request_date'] . '</td>
                <td>' . $row['course_name'] . '</td>
                <td>' . $row['start_date'] . '</td>
                <td>' . $row['type_pay'] . '</td>
                <td>' . $row['review'] . '</td>
                <td>' . $row['status'] . '</td>
                <td>' . $edit . '</td>
                </tr>';
        }
        ?>
    </table>
    <?php echo $pagination;?>
</div>