# Invoice Manager - Part 4

This project is a PHP/PDO Invoice Manager application using a SQLite database.
It reconstructs the required behaviour from Parts 1 through 3 and implements
Part 4 by replacing array/session invoice storage with database-backed CRUD.

## Features

- Lists all invoices or filters by `draft`, `pending`, and `paid`.
- Adds new invoices with server-side validation.
- Updates existing invoices with pre-filled forms and validation.
- Deletes invoices using a POST form.
- Stores all invoice data in `invoice_manager.sqlite`.
- Uses PDO and prepared statements for database operations.
- Uses no `$invoices` array or session storage for invoice persistence.

## Running locally

Run from the project directory with a PHP server:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000
```

## Part 4 observation questions

### Beyond incorporating the `invoice_manager.sqlite` database, what other refactoring did you do for this part of the project?

I refactored the project so that database access, validation, and page rendering are separated into reusable helper files instead of keeping all logic directly inside each page. This makes the project easier to maintain because `index.php`, `add.php`, and `update.php` can share the same validation and database functions. I also kept the delete action as a POST request instead of a regular link so that destructive actions are not triggered accidentally by visiting a URL.

### How well did GitHub Copilot incorporate the database into the project? What challenges did you face? What specific context or prompts did you need to use?

GitHub Copilot was helpful for generating the overall PDO query structure, but it still required careful review to make sure prepared statements were used correctly. The main challenge was making sure the application no longer relied on the old `$invoices` array or session data, because mixing the old and new approaches would make the project harder to debug. The most useful context was to clearly state that the app needed full Create, Read, Update, and Delete behaviour using `invoice_manager.sqlite`, while preserving the same validation and user workflow from Part 3.

### If you were required to refactor the project to use a PostgreSQL database instead of a SQLite database including creating the tables based off the SQLite data, how would you prompt GitHub Copilot to perform this task?

I would prompt GitHub Copilot to inspect the existing SQLite schema and generate equivalent PostgreSQL `CREATE TABLE` statements, including suitable data types, primary keys, and constraints. Then I would ask it to refactor the PDO connection code to use a PostgreSQL DSN, environment-based database credentials, and the same prepared statement workflow used by the SQLite version. I would also ask Copilot to provide a small migration script that reads rows from SQLite and inserts them into PostgreSQL so the project keeps its existing invoice data.

