# Laboratory Activity 15 – Deciding Who May

### 1. Your project answered one question last week and a second one this week. Name both questions, say which one your policy answers, and point at the file that answers the other.

Last week, our project answered the question, "Who are you?" through authentication, which identifies users when they log in. This week, it answers, "What are you allowed to do?" through authorization. The `BookPolicy.php` file determines who can create, update, and delete book records, while `routes/web.php` handles the application's authentication middleware and routes.

### 2. role is not in your User model's $fillable, and yet you set it and saved it in Tinker. Explain why both of those are true, and say what $fillable is actually guarding you against.

The `role` attribute is not included in the `$fillable` array in `app/Models/User.php` because users should not be allowed to assign their own roles through mass assignment. However, I was able to set the role directly in Tinker using `$user->role = 'admin'` and save it using `$user->save()`. The `$fillable` property protects the application against unauthorized mass assignment of sensitive attributes.

### 3. A signed-in non-admin typing your create address gets a 403. A guest typing the same address gets your login page. Say which layer produced each response, and why the two are deliberately different.

A signed-in non-admin receives a 403 Forbidden response because the `BookPolicy` denies the create action when the user's role is not `admin`. The `Gate::authorize()` call in `BookController.php` enforces this authorization rule. A guest is redirected to the login page by the authentication middleware because the guest has not logged in. These responses are different because authentication checks whether someone is logged in, while authorization checks whether that authenticated user has permission to perform an action.

### 4. Your list and detail pages are still open to everybody, and your policy says so. Explain why that is a decision and not something you forgot.

The list and detail pages remain accessible to everyone because viewing book information does not require administrator privileges in this project. The `viewAny()` and `view()` methods in `BookPolicy.php` return `true`, allowing users and guests to browse book records. However, creating, updating, and deleting records are restricted to administrators.

### 5. The same rule is read by your controller and by your list page. What would go wrong if you had written that role check in both places by hand instead of in a policy?

Writing the role checks separately in the controller and the list view could cause inconsistent authorization rules. For example, the interface might show an Edit or Delete button even when the controller would reject the action. Using `BookPolicy.php` provides one central location for authorization rules, which can be accessed by both `BookController.php` through `Gate::authorize()` and `index.blade.php` through `@can` directives.

### 6. What does SESSION_LIFETIME count, what does it not count, and why was there no warning before you found yourself logged out?

`SESSION_LIFETIME` specifies how long a session can remain inactive, measured in minutes. It does not represent the total amount of time a user can stay logged in while actively using the application. There was no warning because Laravel does not automatically display a countdown or expiration notification. When the session expires and the user makes another request to a protected route, the authentication middleware redirects the user to the login page.