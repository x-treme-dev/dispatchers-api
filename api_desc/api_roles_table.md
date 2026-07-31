## Доступы к маршрутам по ролям в системе

| № | Метод |	URL |	Описание | Роль | Заголовки |Передача параметров | Тестовые данные | Токен | Тест |
|---|-------|-------|------------|------|-----------|--------------------|-----------------|-------|------|
| 1 |POST	|/api/register | Регистрация |	Публичный | Accept, Content-Type |email, password, password_confirmation, name   |{"name":"Super-admin","email":"super@admin.com","password":"password123","password_confirmation":"password123"}| после регистарции | Да |
| 2 |POST	|/api/login|	Логин |	Публичный | Accept, Content-Type |email, password | {"name": "super-dmin","email": "super@admin.com","password": "password123"} |после авторизации | Да |
| 3 |GET	|/api/v1/user |	Текущий пользователь в системе | Auth* |  Accept, Authorization  | | | Да |
| 4 |POST	|/api/v1/logout |	Выход |	Auth* | Accept, Content-Type, Authorization  | | | Да |
| 5 |GET	|/api/v1/tickets |	Список тикетов | Auth* | Accept, Authorization | | | Да |
| 6 |POST	|api/v1/tickets	| Создать тикет | Auth* | Accept, Content-Type, Authorization  | |{"filial_id": 1,"date": "2026-07-27", "time": "14:30", "service": "Водопровод", "type": "problem", "description": "Test description", "city": "Moscow", "street": "Main St" }| Да |
| 7 |GET	| /api/v1/tickets/{id} | Просмотр тикета | Auth* |  Accept, Authorization | id | | Да | 
| 8 |PUT	|/api/v1/tickets/{id} |	Обновить тикет | Auth* |  Accept, Content-Type, Authorization  | | {"filial_id": 2,"date": "2026-07-27", "time": "14:30", "service": "Канализация", "type": "problem", "description": "Test description", "city": "Moscow", "street": "Main St" } | Да |
| 9 |DELETE	|/api/v1/tickets/{id} |	Удалить тикет |	Auth* | | | | Да |
| 10 |GET	|/api/v1/admin/users |	Список пользователей |	Admin* | Accept, Authorization | | | Да |
| 11 |POST	|/api/v1/admin/users |	Создать пользователя |	super-admin, admin* | Accept, Content-Type, Authorization | |{"name":"Admin", "email" :"admin@example.com", "password":"password123", "password_confirmation":"password123", "role":"admin"} | Да |
| 12 |PUT	|/api/v1/admin/users/{id} |	Обновить пользователя |	Admin* | Accept, Authorization | | {"name":"Service", "email" :"service@example.com", "password":"password123", "role":"service"}| Да |
| 13 |DELETE	|/api/v1/admin/users/{id} |	Удалить пользователя | Admin* | Accept, Authorization | | | Да |
| 14 |GET	|/api/v1/dispatcher/dashboard |	Дашборд диспетчера	| Dispatcher* | | | Да |
| 15 |GET	|/api/v1/service/dashboard |Дашборд сервиса | Service* | | | Да |


*- авторизированный пользователь с персональным токеном

## Заголовки: 
Accept: application/json; charset=utf-8
Content-Type: application/json; charset=utf-8
Authorization (пример): Bearer 5|DYKQYG602ga3NZo7DO3INywyoIIvrKyypKbX7sgGbdc1014


| Маршрут                  |	Метод   |	admin  | dispatcher | service | statist |
|--------------------------|------------|----------|------------|---------|---------|
| /login                   |	POST    |	 Да	   |    Да      |	Да	  |   Да    |
| /register                |	POST	|    Да	   |    Нет     |   Нет   |   Нет   |
| /v1/user	               |    GET	    |    Да    |    Да      |	Да	  |   Да    | 
| /v1/logout	           |    POST	|    Да    |    Да      |	Да	  |   Да    | 
| /v1/tickets              |    GET	    |    Да    |    Да      |	Да	  |   Да    | 
| /v1/tickets              |	POST	|    Да    |    Да      |   Да 	  |   Нет   |
| /v1/tickets/{id}         |	GET	    |    Да    |	Да      |   Да    |   Нет   |
| /v1/tickets/{id}         |	PUT	    |    Да	   |    Да      |   Да	  |   Нет   |
| /v1/tickets/{id}         |    DELETE	|    Да	   |    Нет	    |   Нет   |   Нет   |
| /v1/filials	           |    GET	    |    Да	   |    Нет	    |   Нет	  |   Нет   |
| /v1/admin/users          |	GET 	|    Да	   |    Нет	    |   Нет	  |   Нет   |	 
| /v1/dispatcher/dashboard |	GET	    |    Да    |    Да      |   Нет   |   Нет   |
| /v1/service/dashboard	   |    GET	    |    Да    |    Нет	    |   Да	  |   Нет   |
| /v1/statist/dashboard	   |    GET	    |    Да    |	Нет 	|   Нет	  |   Да    |




