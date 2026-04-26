<?php
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Приглашение на праздник</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="vine vine-left" aria-hidden="true"></div>
  <div class="vine vine-right" aria-hidden="true"></div>

  <main class="card">
    <h1>Праздничное приглашение</h1>
    <p class="subtitle">Заполните форму: имя, фамилия, члены семьи и короткий опрос.</p>

    <form action="submit.php" method="POST" class="invite-form">
      <label>
        Имя и фамилия
        <input type="text" name="full_name" required placeholder="Например: Иван Иванов">
      </label>

      <label>
        Члены семьи (каждый с новой строки)
        <textarea name="family_members" rows="4" placeholder="Мария Иванова&#10;Алексей Иванов"></textarea>
      </label>

      <label>
        На чем вы планируете приехать?
        <select name="transport" required>
          <option value="">Выберите вариант</option>
          <option value="car">На машине</option>
          <option value="taxi">На такси</option>
          <option value="public">На общественном транспорте</option>
          <option value="walk">Пешком</option>
          <option value="other">Другой вариант</option>
        </select>
      </label>

      <fieldset>
        <legend>Предпочтения в алкоголе</legend>
        <label class="check"><input type="checkbox" name="alcohol_preferences[]" value="wine"> Вино</label>
        <label class="check"><input type="checkbox" name="alcohol_preferences[]" value="champagne"> Шампанское</label>
        <label class="check"><input type="checkbox" name="alcohol_preferences[]" value="whiskey"> Виски</label>
        <label class="check"><input type="checkbox" name="alcohol_preferences[]" value="cocktails"> Коктейли</label>
        <label class="check"><input type="checkbox" name="alcohol_preferences[]" value="none"> Без алкоголя</label>
      </fieldset>

      <label>
        Комментарий / пожелания
        <textarea name="notes" rows="3" placeholder="Например, предпочтения в еде"></textarea>
      </label>

      <button type="submit">Отправить</button>
    </form>
  </main>

  <script src="script.js"></script>
</body>
</html>
