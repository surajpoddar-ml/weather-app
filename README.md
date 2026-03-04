
# 🎬 Movie Finder Website

A dynamic web application that allows users to search for movies, fetch real-time data from an external API, and store that information in a local database for future reference.

<hr>
<br>
<hr>

## 📌 Table of Contents
* [Overview](#-overview)
* [Key Features](#-key-features)
* [Tech Stack](#-tech-stack)
* [Database Overview](#-database-overview)
* [Project Structure](#-project-structure)
* [Installation & Setup](#-installation--setup)
* [Future Enhancements](#-future-enhancements)
* [License](#-license)
* [Author](#-author)

---

## 🚀 Overview

The Movie Finder Website bridges the gap between live movie data and personal collection management. By integrating the **OMDb API**, it provides instant access to film details while ensuring that data is saved and managed efficiently on the backend.

---

## ✨ Key Features

- **🔎 Real-time Search** – Fetch movie details like Title, Year, and Poster using the OMDb API.
- **💾 Database Integration** – Automatically store searched movies in MySQL for persistent access.
- **🎨 Clean UI** – Simple and user-friendly interface for seamless navigation.
- **🔗 RESTful Architecture** – Efficient communication between the client, server, and API.

<hr>
<br>
<hr>

## 🛠️ Tech Stack

- **Frontend:** `HTML5`, `CSS3`, `JavaScript`
- **Backend:** `PHP`
- **Database:** `MySQL`
- **API:** `OMDb API` (Key: `cad054ad`)

<hr>
<br>
<hr>

## 🗄️ Database Overview

- **Database name:** `movie_db`
- **Table:** `searches`
- **Stores:** Successfully fetched movie records and search history.
- **Columns:**
  - `id`: Unique identifier (Primary Key)
  - `title`: Name of the movie
  - `year`: Release year
  - `poster`: URL of the movie poster from the API
  - `search_time`: Timestamp of the search entry

---

## 📂 Project Structure

- `film.html`: The structure of the search interface.
- `film.css`: The styling for the movie cards and layout.
- `film.js`: Handles the asynchronous (AJAX) fetch requests.
- `fetch_movie.php`: The server-side logic and MySQL database integration.
- `movie.webp`: Default placeholder or asset image.

---

## ⚙️ Installation & Setup

1. **Local Server Setup:** Install **XAMPP** or **WAMP** to provide a PHP and MySQL environment.
2. **File Placement:** Move the project folder to the server root (e.g., `C:/xampp/htdocs/`).
3. **Database Initialization:** Open **phpMyAdmin**. The `fetch_movie.php` script is programmed to automatically create the `movie_db` database and `searches` table upon the first search.
4. **Access:** Open your browser and navigate to `http://localhost/Movie-Finder/film.html`.

---

## 🛡️ Future Enhancements

- **🔐 User Authentication:** Allow users to create accounts and save private collections.
- **⭐ Watchlist:** Add a "Heart" icon to save movies to a favorites list.
- **📊 Rating System:** Integration of star ratings and user reviews.
- **🌓 Dark Mode:** A toggle for better viewing experiences at night.

---

## 📜 License

This project is licensed under the **MIT License**.

```text
MIT License
Copyright (c) 2026 Suraj Poddar

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions...

```

---

## 👤 Author

# Suraj Poddar
