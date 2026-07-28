## Доступы к маршрутам по ролям в системе

| Метод |	URL |	Описание | Роль | Заголовки |Передача параметров | Тестовые данные | Токен |
|-------|-------|------------|------|-----------|--------------------|-----------------|-------|
|POST	|/api/login|	Логин |	Публичный | Accept, Content-Type |email, password | admin@example.com,  password123 |после авторизации | 
|POST	|/api/register | Регистрация |	Публичный | Accept, Content-Type |email, password (role, name, password_confirmation) | admin@example.com, password123 | после регистарции |
|GET	|/api/v1/user |	Текущий пользователь в системе | Auth* |  Accept, Authorization  | | | Да |
|POST	|/api/v1/logout |	Выход |	Auth* | Accept, Content-Type, Authorization  | | | Да |
|GET	|/api/v1/tickets |	Список тикетов | Auth* | Accept, Authorization | | | Да |
|POST	|api/v1/tickets	| Создать тикет | Auth* | Accept, Content-Type, Authorization  |{"filial_id": 1,"date": "2026-07-27", "time": "14:30", "service": "Водопровод", "type": "problem", "description": "Test description", "city": "Moscow", "street": "Main St" }| | Да |
|GET	| /api/v1/tickets/{id} | Просмотр тикета | Auth* |  Accept, Authorization | id | | Да | 
|PUT	|/api/v1/tickets/{id} |	Обновить тикет | Auth* |  Accept, Content-Type, Authorization  | {"filial_id": 2,"date": "2026-07-27", "time": "14:30", "service": "Канализация", "type": "problem", "description": "Test description", "city": "Moscow", "street": "Main St" } | | Да |
|DELETE	|/api/v1/tickets/{id} |	Удалить тикет |	Auth* |
|GET	|/api/v1/admin/users |	Список пользователей |	Admin*
|POST	|/api/v1/admin/users |	Создать пользователя |	Admin*
|PUT	|/api/v1/admin/users/{id} |	Обновить пользователя |	Admin*
|DELETE	|/api/v1/admin/users/{id} |	Удалить пользователя | Admin*
|GET	|/api/v1/dispatcher/dashboard |	Дашборд диспетчера	| Dispatcher*
|GET	|/api/v1/service/dashboard |Дашборд сервиса |	Service*


*- авторизированный пользователь с персональным токеном

## Заголовки: 
Accept: application/json; charset=utf-8
Content-Type: application/json; charset=utf-8




