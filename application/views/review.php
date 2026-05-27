<div class="container">
    <h2 class="text-center">Оставить отзыв</h2>
    <form action="user/review_request" method="post">
        <input type="hidden" name="id_request" value="<?= $id_request ?>">
        <div class="mb-3">
            <label for="review" class="form-label">Отзыв</label>
            <textarea name="review" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary" type="submit">Отправить</button>
        </div>
    </form>
</div>