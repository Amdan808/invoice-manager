# Invoice Manager - Part 5

This project is a PHP/PDO Invoice Manager application using a SQLite database.
It builds on Part 4 by adding PDF document uploads for invoices and one
additional feature to improve the user experience.

## Features

- Lists all invoices or filters by `draft`, `pending`, and `paid`.
- Adds new invoices with server-side validation.
- Updates existing invoices with pre-filled forms and validation.
- Deletes invoices using a POST form.
- Uploads a PDF when adding or updating an invoice (PDF files only).
- Saves uploaded PDFs to a `documents` directory as `<invoice_number>.pdf`,
  creating the directory if it does not exist and replacing the file on update.
- Shows a **View PDF** button that opens an invoice's PDF in a new browser tab.
- Removes the associated PDF when an invoice is deleted.
- Adds a search field and summary cards as the additional feature.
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

I incorporated a search and summary feature into the Invoice Manager application. The search field lets the user filter invoices by invoice number, client name, or client email, and the summary cards show the number of invoices and total value currently displayed. This improves the overall user experience because the list becomes easier to scan as more invoices are added. If I continued improving the project, I would add sorting by amount, status, and date so users could organize the table in more ways. I would also add login accounts if the project needed to separate invoices for different users or companies.

### How did your use of GitHub Copilot change throughout the project? Are you more likely or less likely to use GitHub Copilot or any GenAI for coding assistance in the future? Explain why.

My use of GitHub Copilot became more specific as the project progressed. At first, it was useful for generating basic markup and repeated table code, but later parts required clearer prompts about validation, PDO, file uploads, and the exact assignment rules. I learned that Copilot is most helpful when I already understand the structure I want and use it to speed up implementation rather than letting it design everything by itself. I am more likely to use Copilot or another GenAI tool in the future because it can save time on repetitive coding tasks. However, I would still test the output carefully, especially for security-sensitive features like file uploads, database changes, and form handling.

### What have you learned from completing the Invoice Manager application? How will those skills help you in the future?

Completing the Invoice Manager application helped me understand how a PHP project can grow from simple arrays into a full CRUD application using a database. I learned how to validate form data, use POST requests for changes, work with PDO prepared statements, and manage uploaded files safely. I also learned why it is important to keep helper functions, page templates, and page-specific logic organized as the project becomes larger. These skills will help me in future web development work because many applications need the same basic patterns: forms, validation, data storage, file handling, and user-friendly display pages. They will also help me read and debug existing PHP applications more confidently.

## Notes

The `documents` directory is created automatically when a PDF is uploaded. The
assignment instructions say to remove the `documents` directory before
submission, so uploaded test files are not committed. It is also listed in
`.gitignore`.
