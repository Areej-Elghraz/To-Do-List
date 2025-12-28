let taskList = document.getElementById("tasks-container");
let add = document.querySelector(".add-task button");
let changeColor = document.querySelector(".change-color");
let colorsItems = document.querySelectorAll(".colors li");

// Updated by Areej
window.addEventListener("DOMContentLoaded", () => {
    const theme = localStorage.getItem("dark") || "light-theme";
    const sun = document.querySelector(".sun");
    const moon = document.querySelector(".moon");
    const themeEl = document.querySelector(".theme");
    const toDo = document.querySelector(".to-do");
    const userName = document.querySelector(".user-data .name");
    const rememberLabel = document.querySelector(".remember .label");
    const askLink = document.querySelector(".ask-link a");

    const elements = [toDo, userName, askLink, rememberLabel];

    if (theme === "dark-theme") {
        elements.forEach((el) => {
            el?.classList.add("dark-theme");
        });
        sun.style.display = "none";
        moon.style.display = "block";
        themeEl.style.backgroundColor = "#2f2e2e";
    } else {
        elements.forEach((el) => {
            el?.classList.remove("dark-theme");
        });
        sun.style.display = "block";
        moon.style.display = "none";
        themeEl.style.backgroundColor = "#a4d7fb";
    }

    // ------------------------------------------------------
    const iconColor = localStorage.getItem("dataset");
    const savedColor = localStorage.getItem("color");
    if (savedColor && iconColor) {
        const changeColor = document.querySelector(".change-color");
        changeColor.dataset.color = savedColor;
        changeColor.style.backgroundImage = savedColor;

        document.querySelectorAll("button")?.forEach((btn) => {
            btn.style.backgroundImage = savedColor;
        });

        document.querySelectorAll("#tasks-container li i")?.forEach((icon) => {
            icon.style.color = iconColor;
        });

        colorsItems.forEach((el) => {
            if (el.dataset.color === savedColor) {
                el.classList.add("active");
            } else {
                el.classList.remove("active");
            }
        });
    }
});

// complete task
document.addEventListener("click", function (el) {
    const li = el.target.closest(".task-item");
    if (!li) return;
    if (el.target.tagName === "BUTTON") return;

    const checkbox = li?.querySelector(".checkbox");
    const form = li?.querySelector(".update-form");
    const span = li?.querySelector("span");
    const icon = li?.querySelector("i");

    if (!checkbox || !form || !span || !icon) return;

    checkbox.checked = !checkbox.checked;
    span?.classList.toggle("completed", checkbox.checked);

    if (checkbox.checked) {
        icon?.classList.remove("fa-regular", "fa-circle");
        icon?.classList.add("fa-solid", "fa-circle-check");
    } else {
        icon?.classList.remove("fa-solid", "fa-circle-check");
        icon?.classList.add("fa-regular", "fa-circle");
    }

    localStorage.setItem(`task-${li?.dataset.id}`, checkbox.checked);

    form?.submit();
});

// delete task
function restore_task() {
    return confirm("Are you sure about restoring this task?!");
}
function delete_task() {
    return confirm("BE CAREFUL!!!\nAre you sure about deleting this task?!");
}
function delete_task_permanently() {
    return confirm(
        "BE CAREFUL!!!\nAre you sure about deleting this task permanently?!"
    );
}
function delete_task_permanently() {
    return confirm(
        "BE CAREFUL!!!\nAre you sure about deleting all tasks permanently?!"
    );
}

// Dark-light Theme
document.querySelector(".theme").addEventListener("click", function (ele) {
    const toDo = document.querySelector(".to-do");
    const userName = document.querySelector(".user-data .name");
    const rememberLabel = document.querySelector(".remember .label");
    const askLink = document.querySelector(".ask-link a");

    const elements = [toDo, userName, askLink, rememberLabel];

    if (ele.target.classList[1] === "sun") {
        ele.target.style.display = "none";
        document.querySelector(".moon").style.display = "block";
        ele.target.parentElement.style.backgroundColor = "#2f2e2e";
        elements.forEach((el) => {
            el?.classList.add("dark-theme");
        });
        window.localStorage.setItem("dark", "dark-theme");
    } else if (ele.target.classList[1] === "moon") {
        ele.target.style.display = "none";
        document.querySelector(".sun").style.display = "block";
        ele.target.parentElement.style.backgroundColor = "#a4d7fb";
        elements.forEach((el) => {
            el?.classList.remove("dark-theme");
        });
        window.localStorage.setItem("dark", "light-theme");
    }
    window.localStorage.setItem(
        "sun",
        window.getComputedStyle(document.querySelector(".sun"))["display"]
    );
    window.localStorage.setItem(
        "moon",
        window.getComputedStyle(document.querySelector(".moon"))["display"]
    );
    window.localStorage.setItem(
        "themeBack",
        window.getComputedStyle(document.querySelector(".theme"))[
            "background-color"
        ]
    );
});

// Change to Chosen Color
colorsItems.forEach((el) => {
    el.addEventListener("click", function () {
        // Remove Active Class From All Element
        colorsItems.forEach((el) => {
            el.classList.remove("active");
        });
        el.classList.add("active");
        changeColor.style.backgroundImage =
            window.getComputedStyle(el)["backgroundImage"];
        changeColor.dataset.color = el.dataset.color;
        localStorage.setItem("dataset", el.dataset.color);
        // Change Buttons Color
        document.querySelectorAll("button")?.forEach((btn) => {
            btn.style.backgroundImage =
                window.getComputedStyle(el)["backgroundImage"];
        });
        // Change Icons Color
        document.querySelectorAll("#tasks-container li i")?.forEach((icon) => {
            icon.style.color = el.dataset.color;
        });
        window.localStorage.setItem(
            "color",
            window.getComputedStyle(el)["backgroundImage"]
        );
    });
});
