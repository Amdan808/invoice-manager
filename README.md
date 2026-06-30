# Invoice Manager - Part 5

An Invoice Manager web app written in PHP and PDO over a SQLite database. Part 5
builds on Part 4 by adding PDF uploads for invoices, plus one extra feature of my own.

## Features

- Lists all invoices or filters by `draft`, `pending`, and `paid`.
- Adds new invoices with server-side validation.
- Updates existing invoices with pre-filled forms and validation.
- Deletes invoices using a POST form.
- Uploads a PDF when adding or updating an invoice (PDF files only).
- Saves uploaded PDFs to a `documents` directory as `<invoice_number>.pdf`, creating
  the directory if it does not exist and replacing the file on update.
- Shows a View PDF button that opens an invoice's PDF in a new browser tab.
- Removes the associated PDF when an invoice is deleted.
- Adds a search field and summary cards as the extra feature.
- Stores all invoice data in `invoice_manager.sqlite` using PDO prepared statements.

## Running locally

Run from the project directory with a PHP server:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000
```

## Part 5 observation questions

### What new feature did you incorporate into the Invoice Manager application? What other changes would you make to the project? Explain why.

For my own feature I added search and summary cards. The search box filters invoices by number, client name, or email, and the cards show how many invoices are listed and their total value. As the list grows, that makes it much easier to scan. If I kept working on it, I would add sorting by amount, status, and date, and login accounts if different users or companies needed their invoices kept separate.

### How did your use of GitHub Copilot change throughout the project? Are you more likely or less likely to use GitHub Copilot or any GenAI for coding assistance in the future? Explain why.

My prompts to Copilot got more specific as I went. Early on it was useful for basic markup and repeated table code, but the later parts needed clearer prompts about validation, PDO, file uploads, and the exact assignment rules. It helps most when I already know the structure I want and use it to speed up the typing instead of letting it design everything. I will keep using it because it saves time on repetitive work, but I still test the output carefully, especially around file uploads, database changes, and form handling.

### What have you learned from completing the Invoice Manager application? How will those skills help you in the future?

Building this out showed me how a PHP project grows from simple arrays into a full CRUD app backed by a database. I got practice validating form data, making changes through POST requests, using PDO prepared statements, and handling uploaded files safely. The part that stuck with me was keeping helper functions, templates, and page logic separate as the project got bigger. Most web apps reuse the same patterns, so this carries over, and it also makes reading and debugging existing PHP a lot less intimidating.

## Notes

The `documents` directory is created automatically on the first PDF upload. The
assignment says to remove it before submission, so test uploads are never committed,
and it is in `.gitignore` anyway.
