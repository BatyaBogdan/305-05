<div class="container">
    <h2 class="text-center">Добро пожаловать, <?php echo $this->session->userdata('fio');?>!</h2>
    <table class="table">
        <tr>
            <th>№</th>
            <th>Дата заявки</th>
            <th>Наименование курса</th>
            <th>Дата начала обучения</th>
            <th>Тип оплаты</th>
            <th>Отзыв</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
        <?php
            foreach($requests as $row){
                if($row['status'] == 'Обучение завершено' and $row['review'] == NULL){
                    $review = '<a href="user/review?id_request='.$row['id_request'].'" class="btn btn-primary">Оставить отзыв</a>"';
                }
                else {
                    $review = '';
                }
                echo '<tr>
                <td>'.$row['id_request'].'</td>
                <td>'.$row['request_date'].'</td>
                <td>'.$row['course_name'].'</td>
                <td>'.$row['start_date'].'</td>
                <td>'.$row['type_pay'].'</td>
                <td>'.$row['review'].'</td>
                <td>'.$row['status'].'</td>
                <td>'.$review.'</td>
                </tr>';
            }
        ?>
    </table>
</div>