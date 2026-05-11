//https://developer.mozilla.org/en-US/docs/Web/API/Window/load_event

window.addEventListener("load", (event) => {
  const data = [...document.querySelectorAll("#stockGrid > .stock-card")];

  console.log({ data });

  console.log("page is fully loaded");
});

function chng(){
  document.getElementById("detailTicker").innerHTML = "Hello";
};
