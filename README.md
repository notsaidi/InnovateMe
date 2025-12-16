# 🚀 InnovateMe

**InnovateMe** is a comprehensive web platform designed to foster innovation and community engagement. It integrates Event Management, Idea Sharing, and Job Opportunities into a single, cohesive application built with a robust PHP MVC architecture.

## ✨ Key Features

### 📅 Events Management
- **Browse Events**: View upcoming conferences, workshops, and meetups.
- **Join Events**: Seamless registration for users.
- **Sponsorship**: Companies can apply to sponsor events.
- **Admin Controls**: Create, edit, and delete events with AI-assisted image generation.

### 💡 Ideas Feed
- **Share Ideas**: Users can post their innovative concepts.
- **Community Interaction**: Upvote system to rank the best ideas.
- **Translation**: Built-in feature to translate idea descriptions (EN/FR/AR/ES).
- **Categories**: Filter ideas by Tech, Business, Design, and more.

### 💼 Job Offers (Offres)
- **Job Board**: View and filter available job opportunities.
- **Application**: "Postuler" features for specific offers or spontaneous applications.
- **Recruiter Tools**: Manage job listings (Add/Edit/Delete).

### 🔒 User Experience & Security
- **Guest Access**: Browse content freely; restricted actions (like voting or applying) prompt a login.
- **Global Notifications**: Smooth, top-left toast notifications for feedback (replacing intrusive alerts).
- **Custom Modals**: Stylish confirmation dialogs for critical actions.
- **Admin Dashboard**: Centralized control panel for managing users, content, and statistics.

## 🛠️ Technology Stack
- **Backend**: Native PHP (MVC Pattern)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Styling**: Custom Theme + Templatemo Integration

## ⚙️ Installation & Setup

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/yourusername/innovateme.git
    cd innovateme
    ```

2.  **Database Configuration**
    - Import the database schema (SQL file) into your MySQL server.
    - Update `config.php` with your database credentials:
        ```php
        self::$pdo = new PDO(
            'mysql:host=localhost;dbname=innovate_db', 
            'root', 
            ''
        );
        ```

3.  **Run the Application**
    - Place the project folder in your server's root directory (e.g., `htdocs` for XAMPP).
    - Access the application via browser: `http://localhost/InnovateMe/view/indexe.php`

## 📂 Project Structure

- **/controller**: Handles business logic and request processing.
- **/model**: Database interactions and data entities.
- **/view**: User interface files (HTML/PHP templates).
    - **/Offres**: Job offer specific views.
    - **/assets**: CSS, JS, and image resources.
- **/public**: Public-facing assets and entry points.

## 👥 Contributing
Contributions are welcome! Please fork the repository and submit a pull request for review.

---
*Built with ❤️ by the InnovateMe Team*
