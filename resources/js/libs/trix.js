import Trix from "trix";

window.Trix = Trix;

document.addEventListener("trix-file-accept", (event) => {
    event.preventDefault();
});

export default Trix;
