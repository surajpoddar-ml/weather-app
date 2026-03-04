let APIKey = "cad054ad";
let searchInput = document.getElementById("searchinput");
let searchBtn = document.getElementById("searchbtn");
let imageContainer = document.querySelector(".image-container");

async function fetchMovies(movieName) {
  try {
    const response = await fetch(
      `fetch_movie.php?q=${encodeURIComponent(movieName)}`
    );
    const data = await response.json();

    if (data.Response === "False") {
      imageContainer.innerHTML = `<h1>Enter correct movie .OK</h1>`;
      return;
    }


    const movie = data; 
    imageContainer.innerHTML = `
      <img src="${movie.Poster}" alt="${movie.Title}" style="width:200px;">
      <div class="moviecard">
        <h1>${movie.Title}</h1><br>
        <p><strong>Year:</strong> ${movie.Year}</p>
        <p><strong>Type:</strong> ${movie.Type}</p>
        <p><strong>Director:</strong> ${movie.Director ? movie.Director : "N/A"}</p>
      </div>
    `;

  } catch (error) {
    imageContainer.innerHTML = "<h1>Something went wrong. Try again!</h1>";
    console.error(error);                                                                                                    
  }
}

searchBtn.addEventListener("click", function () {
  const movieName = searchInput.value.trim();

  if (!movieName) {
    imageContainer.innerHTML = "<h1>PLEASE ENTER MOVIE NAME FIRST</h1>";
    return;
  }

  fetchMovies(movieName);
});