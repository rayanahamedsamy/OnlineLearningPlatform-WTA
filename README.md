# OnlineLearningPlatform-WTA

## Final Term Lab Task 01 - PHP Server-Side Validation

Run with XAMPP (put the project in `htdocs`) or `php -S localhost:8000` inside `OnlineLearningPlatform/`, then open the `.php` pages.
Login and Instructor Registration post to themselves; the rules live in the module's `control/` folder.

| Form | Page | Validation file | Predefined PHP functions used |
|---|---|---|---|
| Login | `commonui/view/login.php` | `commonui/control/login_validation.php` | isset, trim, empty, str_contains, filter_var, strlen, in_array |
| Instructor Registration | `instructor/view/register_instructor.php` | `instructor/control/register_instructor_validation.php` | isset, trim, empty, filter_var, in_array, strlen, strcmp |

Login and Instructor Registration also keep their JavaScript validation. To see the PHP error messages on those two pages, turn off JavaScript in the browser (Chrome DevTools > Ctrl+Shift+P > "Disable JavaScript").
