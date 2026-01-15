# SamHub Website

This is the code for my personal website that I have designed from scratch. The frontend is designed with Bootstrap and some sprinkle of jQuery and the backend uses PHP along with MySQL database.

## Pages

- Home
- About
- Posts
- Contact

# Coding Rules
[20250115]
This project is to be written with plain functional style PHP, without any fancy framework. Therefore, some self imposed discipline is required to prevent it from becoming spaghetti code. 

- All core functions must be prefixed with `sm_` in order to prevent namespace collision.
- Core function should not contain any HTML code. They must contain only PHP.
- HTML should be used only in the template files along with PHP for dynamic contents. 
- PHP code used in the template should only render data which has been already passed to the template page. It should not attempt to fetch any new data. 
- Conditional rendering is permitted inside the templates (with if, etc.)
- Loops can also be used inside the templates, provided the data comes from previous layer.
- Always start php blocks with <?php and **not <?**
- The shorthand for echo **<?= ... ?>** may be used.
