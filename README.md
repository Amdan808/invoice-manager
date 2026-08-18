# Invoice Manager

- Name: **Tarik Madi**
- Student Number: **041196404**
- Section Number: **CST8257 Section 350**

## Part 2 - Add invoices with persistent data

This part refactors the multipage site into a single `index.php` that uses `$_GET`
query selectors to list invoices by status, deletes the separate status pages, and
adds an `add.php` form that POSTs new invoices to `index.php`. New invoices are
kept in a PHP session so they persist across pages and throughout the session.

## Features

- One `index.php` that lists invoices for `all`, `draft`, `pending`, and `paid`
  using a `$_GET['status']` query selector and `array_filter`.
- Navigation links that let the user jump to each of the four invoice lists.
- `add.php` with a form for Client Name, Client Email, Invoice Amount, and
  Invoice Status that submits via POST to `index.php`.
- A link on the home page to reach the add form.
- `$_POST` data is used to add a new invoice, and PHP sessions keep the new
  invoices persistent across the user's session.
- Responsive, well-designed layout for desktop and mobile.

## Running locally

Run from the project directory with a PHP server:

```bash
php -S localhost:8000
```

Then open http://localhost:8000.

## Part 2 observation questions

### What challenges did you have refactoring the project using GitHub Copilot? What extra instructions or context did you need to provide?

The main challenge with Copilot during this refactor was that it kept suggesting
separate files for each status even after I said I wanted one `index.php` driven by
`$_GET`. To fix that, I had to give it a more specific prompt that named the exact
query selector to use and told it to delete the old `draft.php`, `pending.php`, and
`paid.php` files. It also needed context about where the invoice data lives so its
suggestions used the same `$invoices` array and `array_filter` we already had in the
project. Once I gave it those details, the refactor came together much more cleanly.

### In PHP, what does the term "superglobals" mean and how do those variables differ from other variables? Provide a list of "superglobals" and when to use them?

Superglobals are built-in PHP variables that are available in every scope of the
script, so you do not need to use the `global` keyword to access them inside
functions. Unlike normal variables, they are always defined by PHP and hold data
about the request, the server, and the environment. The main superglobals are
`$_GET`, `$_POST`, `$_REQUEST`, `$_SESSION`, `$_COOKIE`, `$_SERVER`, `$_FILES`,
`$_ENV`, and `$GLOBALS`. In this project I used `$_GET` to read the status query
selector, `$_POST` to read the add form data, and `$_SESSION` to keep the new
invoices persistent across pages.

### What improvements or changes would you make to the project either in additional features or improvement in the existing code?

I would add server-side validation to the add form so that invalid data like an
empty client name or a non-numeric amount is rejected with a clear message. I would
also add the ability to update and delete invoices, which would make the app a
complete CRUD example rather than create-and-read only. Another improvement would be
to store the invoice data in a database instead of only in a session, so the added
invoices survive a browser restart and can be shared.