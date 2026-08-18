# Invoice Manager

- Name: **Tarik Madi**
- Student Number: **041196404**
- Section Number: **CST8257 Section 350**

## Part 1 observation questions

### What was your experience using GitHub Copilot? How accurate and valid was the generated code? What worked and didn't work when using GitHub Copilot?

My overall experience with GitHub Copilot for this assignment was positive. The generated code for looping over the invoices array and building the HTML table was accurate and valid, and it saved time on the repetitive markup. What worked well was asking for small, specific pieces, like the table rows for one layout and then reusing that structure across the four pages. What did not work as well was expecting Copilot to understand the whole project at once; without clear instructions it sometimes returned code that did not match the array keys or produced more than I asked for.

### How different was the generated code compared to what you would have written? Did you make any changes to the generated code? Explain why or why not.

The generated code was fairly close to what I would have written, mainly because the task was simple display logic. I did make changes to the generated code, mostly to keep the four pages consistent: I used `array_filter` with an inline arrow function on every status page and reused the same header, footer, and table markup so the site looks uniform. I also replaced placeholder styling with my own CSS file because I wanted a cleaner, responsive layout than the default suggestions.

### What do you like and dislike about PHP so far? How does PHP differ from other programming languages you have used?

I like how PHP is built for the web, because you can mix logic and HTML in one file and get a page running with almost no setup. I also like `array_filter` and the superglobal arrays, which make common tasks like filtering data feel natural. What I dislike so far is the inconsistent function naming and that PHP code inside HTML can get messy if you do not keep templates organized. Compared to languages like Python or JavaScript, PHP feels more specialized to web servers, but it shares the same idea of loose typing and built-in data structures, so it was not hard to pick up.