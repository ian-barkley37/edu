# Local Installation Guide

This guide will assist you in setting up a local environment for our project using the MAMP software stack, which encompasses MySQL, Apache, Mail, and PHP.

## Prerequisites

- **MAMP**: It is imperative to use MAMP, as the application is dependent on `.htaccess` for URL routing through Apache's `mod_rewrite`. While it's possible to set up with NGINX, it involves a more complex configuration process. For MacOS users, we recommend downloading and installing [MAMP PRO](https://www.mamp.info/en/mamp-pro/mac/) for a streamlined setup experience.

## Setup Instructions

1. **Install MAMP** (macOS users):

   Download and install [MAMP PRO](https://www.mamp.info/en/mamp-pro/mac/) to facilitate the local server environment setup.

2. **GitHub Repository Setup**:

    - Download and install the [GitHub Desktop client](https://desktop.github.com/) to handle the repository cloning and manage your SSH keys seamlessly.
    - Use GitHub Desktop to clone the necessary repository to your local system.

   > Note: Leveraging GitHub Desktop simplifies the SSH key management for secure connections to your repository.

3. **Domain Setup in MAMP**:

    - Open MAMP and create a new domain.
    - Set the document root to point to the directory where you cloned the GitHub repository.

4. **Environment Variables**:

    - Create a `.env` file in the root directory of your project.
    - Configure the environment variables to match your database setup, following the format below:

   ```env
   DB_HOST='localhost'
   DB_USER='root'
   DB_PASSWORD='root'
   DB_NAME='edugpt'
   ```

   > Note: MAMP local defaults to `root` for both the username and password. Adjust `DB_NAME` to the name you have chosen for your database.

## Conclusion

With the setup complete, you are now ready to work in the local environment for the project. The necessity for Apache due to the existing routing setup is covered by utilizing MAMP, aiding you in diving straight into coding without wrestling with server configurations. Happy coding!
