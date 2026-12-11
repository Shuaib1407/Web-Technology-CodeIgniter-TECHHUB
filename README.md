Name : SHUAIB AHMED        

Registration Number:   24UG00560


# TechHub

TechHub is a technology-news website built with CodeIgniter 4 and PHP. Visitors can read articles, while registered users can publish and manage their own articles and update their profile.

## Features

- Browse featured technology and iPhone news, plus articles published by users.
- Register and log in with validated account details; passwords are stored as hashes.
- Publish, edit, and delete articles while signed in. Users can manage only their own articles.
- View and update profile name and email details.
- Sign out and return to the home page or login screen.
- Use a simple, responsive layout with plain page backgrounds, unboxed content, and neutral buttons.

## Built with

- CodeIgniter 4
- PHP 8.2+
- MySQL

## Run locally

1. Install the project dependencies with `composer install`.
2. Configure the database connection in the CodeIgniter `.env` file and create the `users` and `articles` tables expected by the application.
3. Start the development server from the project directory:

   ```sh
   php spark serve
   ```

4. Open the local URL printed by the server.

## Evidence

### Home page

![TechHub home page](Evidence/home-page.png)

- Shows the TechHub navigation and featured technology and iPhone news.
- Signed-in users can reach publishing and profile pages from the navigation.

### Published articles

![Published articles](Evidence/published-article.png)

- Shows the public news page with featured stories and a published article.
- Article titles and their content appear together in the news listing.

### Edit and delete articles

![Edit and delete articles](Evidence/edit-delete-articles.png)

- Provides fields for updating an article's title and content.
- Each article also has a delete action.

### Profile

![Profile page](Evidence/profile-page.png)

- Displays the signed-in user's name and email in editable fields.
- The form lets the user save updated profile information.

### Logged out

![Logged-out page](Evidence/log-out-page.png)

- Confirms that the user has signed out.
- Offers links back to the home page or the login page.

### Database in phpMyAdmin

![Database tables in phpMyAdmin](Evidence/php-my-admin.png)

- Shows the `newstech` database in phpMyAdmin.
- Its table list includes `articles` and `users`.
