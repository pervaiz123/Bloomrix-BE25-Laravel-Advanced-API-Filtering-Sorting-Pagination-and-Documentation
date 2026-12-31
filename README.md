# BE25 — Advanced API Filtering, Sorting, Pagination, and Documentation

BE25 extends the BE24 Employee Management API. It keeps the existing Sanctum authentication, employee CRUD, department endpoints, policies, and response-error handling. The employee listing adds validated search, filters, sorting, and configurable pagination.

## Requirements

- PHP 8.3 or newer
- Composer
- MySQL from XAMPP
- Postman

## Installation — Windows / XAMPP

Extract the project to:

`C:\xampp\htdocs\Bloomrix_PHP\Laravel\BE-25`

Create a MySQL database named `be25_employee_management`. Before running migrations, set `DB_PASSWORD` in `.env` to the password configured for your local MySQL `root` account. The example `.env` leaves it blank; do not leave it blank when your MySQL account requires a password. Then run these commands in CMD:

```cmd
cd /d C:\xampp\htdocs\Bloomrix_PHP\Laravel\BE-25
composer install
if not exist .env copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan optimize:clear
C:\xampp\php\php.exe artisan migrate --seed
C:\xampp\php\php.exe artisan test
C:\xampp\php\php.exe artisan route:list --path=api
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8025
```

API base URL: `http://127.0.0.1:8025/api/v1`

## Seeded credentials

| Role | Email | Password |
|---|---|---|
| Admin | `admin@be24.test` | `Admin@12345` |
| Employee | `employee@be24.test` | `Employee@12345` |

The seeder creates the Engineering, Human Resources, and Finance departments and a sample employee with a joining date, salary, and employment status.

## Authentication

First request a Sanctum bearer token:

`POST /api/v1/auth/login`

```json
{
  "email": "admin@be24.test",
  "password": "Admin@12345",
  "device_name": "Postman Admin"
}
```

Send the returned token on protected requests:

```text
Accept: application/json
Authorization: Bearer YOUR_ACCESS_TOKEN
```

The employee listing requires an active admin token with the `employees:read:any` ability.

## Employee listing

`GET /api/v1/employees`

Supported query parameters:

| Parameter | Description | Validation |
|---|---|---|
| `search` | Matches employee name **or** email | String, max 100 characters |
| `department_id` | Filter one department | Existing department ID; cannot be combined with `department_ids` |
| `department_ids[]` | Filter multiple departments | 1–50 distinct existing department IDs |
| `designation` | Exact designation match | String, max 100 characters |
| `joining_date_from` | Inclusive joining-date lower bound | `YYYY-MM-DD` |
| `joining_date_to` | Inclusive joining-date upper bound | `YYYY-MM-DD`, on/after `joining_date_from` when supplied |
| `employment_status` | Employment status | `active`, `inactive`, or `on_leave` |
| `sort_by` | Sort field | `name`, `joining_date`, or `salary` |
| `sort_direction` | Sort direction | `asc` or `desc` |
| `per_page` | Results per page | Integer from 1 to 100; default 10 |
| `page` | Page number | Positive integer; default 1 |

Multiple `department_ids[]` values are combined with OR (`IN`). Different filter categories are combined with AND. The name/email OR search is grouped before the other filters are applied.

Examples:

```text
GET /api/v1/employees?search=alex
GET /api/v1/employees?department_id=1
GET /api/v1/employees?department_ids[]=1&department_ids[]=2
GET /api/v1/employees?designation=Software%20Engineer
GET /api/v1/employees?joining_date_from=2024-01-01&joining_date_to=2025-12-31
GET /api/v1/employees?employment_status=active
GET /api/v1/employees?sort_by=salary&sort_direction=desc
GET /api/v1/employees?department_ids[]=1&department_ids[]=2&designation=Software%20Engineer&employment_status=active&per_page=5&page=1
```

The paginator applies the page size as its limit and calculates the offset from `(page - 1) * per_page`. The response includes the existing `success`, `message`, and `data` fields, plus Laravel pagination `links` and `meta`. Pagination metadata includes `current_page`, `from`, `last_page`, `per_page`, `to`, and `total`. Each employee contains its user name/email, department object, designation, joining date, salary, and employment status.

## API documentation and Postman

- Full endpoint, parameter, validation, and response documentation: `docs/API_DOCUMENTATION.md`
- OpenAPI 3.1 description: `docs/openapi.yaml`
- Postman collection: `postman/BE25_Advanced_API.postman_collection.json`

Import the Postman collection, run **Login Admin** first, then run the employee-list requests. The login request saves the returned token in the collection variable `adminToken`.

## Automated tests

Run:

```cmd
C:\xampp\php\php.exe artisan test
```

The feature tests cover employee search, grouped OR search, single and multiple department filters, designation, date range, employment status, combined filters, sorting, configurable pagination, invalid filter parameters, and the existing API behaviour.
