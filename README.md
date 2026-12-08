# User Management in CodeIgniter

A small PHP and MySQL sample for managing user records through server-rendered admin screens.

## Case study

I built a simple workflow for listing, adding, editing, and deleting users. A CodeIgniter controller connects the form views to a model backed by the MySQL `users` table. The create flow checks required fields, email format and uniqueness, and minimum phone length, then returns validation feedback to the form.

## Explore the code

- [Routes](app/Config/Routes.php) for the user list and form operations
- [Users controller](app/Controllers/Users.php) for request handling and redirects
- [User model](app/Models/UserModel.php) for the table mapping and validation rules
- [User list](app/Views/user_view.php), [create form](app/Views/add_user.php), and [edit form](app/Views/edit_user.php)

## Try locally

Use PHP and Composer versions compatible with [composer.json](composer.json), along with a local MySQL instance.

1. Run `composer install`.
2. Configure a local database connection using CodeIgniter environment settings. The model expects a `users` table with an auto-incrementing `id`, plus `name`, `email`, and `phone` fields. Store phone numbers as text to retain leading zeroes.
3. Run `php spark serve` and visit `http://localhost:8080/users`.

Use test data in a local environment. This sample focuses on CRUD and form validation, and does not include authentication.

[Alok Kumar Panday](https://github.com/Alok345) · [Portfolio](https://alok-sde.vercel.app/) · [License](LICENSE)
