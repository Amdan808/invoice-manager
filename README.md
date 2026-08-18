# Invoice Manager - Part 3

An Invoice Manager web app written in PHP that lets a user list, add, update, and
delete invoices with server-side validation.

## Features

- Lists all invoices or filters by `draft`, `pending`, and `paid`.
- Adds new invoices with server-side validation.
- Updates existing invoices with pre-filled forms and validation.
- Deletes invoices using a POST form (only the submit button is visible).
- Keeps all changes persistent through the user's session.
- Responsive, well-designed layout for desktop and mobile.

## Running locally

Run from the project directory with a PHP server:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000
```

## Part 3 observation questions

### What challenges did you face getting GitHub Copilot to properly incorporate form validation? How did GitHub Copilot validation code differ from what was taught in class?

I did not run into much of a challenge getting GitHub Copilot to incorporate the
form validation for the add and update forms. It produced the standard checks I
needed -- required fields, a valid email, an integer amount, and the status
whitelist -- in a single validation function. The main difference from what we
did in class was structure: Copilot grouped everything into one reusable function
that returns the cleaned values and the errors together, while the class examples
tended to validate each field inline. That ended up being an improvement because
both forms share the same rules, so the validation cannot drift apart between
add.php and update.php.

### Did GitHub Copilot use any code that you didn't understand or made any changes that you didn't like? If so, explain. What did/would you do if there was generated code that you didn't understand?

Yes, a few times Copilot generated code I did not fully understand, and sometimes
it does things that seem a bit stupid, like solving a simple problem in an
overly complicated way. When it goes off track and does not do what I want, I
usually have to re-prompt it with a clearer or more specific instruction. When I
come across generated code I do not understand, I ask Copilot to explain it, and
if the explanation still does not convince me, I rewrite that part myself so I
know exactly what it does.

### What changes would you make to the quality of your code? How would you prompt GitHub Copilot to make those changes?

If I kept improving this project, I would focus on code quality rather than
adding features. The code has almost no comments right now, so I would add a
short explanation to each function describing what it does and why. I would also
tighten the error handling around the database calls so a failed query shows a
friendly message instead of a raw PHP error. To get Copilot to make these
changes, I would prompt it with something like "add a docblock explaining each
function" and "wrap the database operations in try/catch with a user-friendly
error," and ask it to keep the changes minimal and consistent with the existing
style.