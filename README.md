# simple-form

A basic PHP form built to practice handling POST data and page redirects.

## About

The project has a form with a text area. When submitted, the text is sent via POST to a second script, which processes it and redirects the user back to the form with a success message.

## Structure

```
simple-form/
├── formulario.php   # Displays the form and shows a success message after submission
└── gravar.php        # Receives the POST data, processes the text, and redirects back
```

## How to run

1. Place the project on a local server with PHP support (e.g. XAMPP).
2. Start Apache.
3. Open `http://localhost/simple-form/formulario.php` (or your configured address) in the browser.
4. Fill in the text field and submit — you should see a success message after the redirect.

## Status

Class project, made for learning purposes, no ongoing maintenance planned.
