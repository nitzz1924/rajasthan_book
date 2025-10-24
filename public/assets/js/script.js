// const { data } = require("autoprefixer");

const box = document.querySelectorAll(".box");
const tabs = document.querySelectorAll(".tabs");
const track = document.querySelectorAll(".mainbox");
const slider = document.querySelectorAll(".slide");
//tab functionality
const tabbtn = document.querySelectorAll(".tabs");
const tabview = document.querySelectorAll(".tabviews");
const gamesection = document.querySelectorAll(".game-section");
const aigamesection = document.querySelectorAll(".ai-game-section");
const gamename = document.querySelectorAll(".game-name");

let count;
let runauto;
let isDragging = false;
let startX = 0;
let currentX = 0;
const mq = window.matchMedia("(max-width: 768px)");
let gametime;
let gameid;
function updateSVG(e) {
    if (e.matches) {
        track.forEach((trackElement, trackindex) => {
            const slides = Array.from(trackElement.children);
            const slideWidth = slides[0].offsetWidth;

            if (slides.length > 1) {
                const firstClone = slides[0].cloneNode(true);
                const lastClone = slides[slides.length - 1].cloneNode(true);
                trackElement.appendChild(firstClone);
                trackElement.insertBefore(lastClone, slides[0]);

                let index = 1;
                let interval;
                trackElement.style.transform = `translateX(${
                    -slideWidth * index
                }px)`;

                function moveToSlide() {
                    trackElement.style.transition = "transform 0.5s ease";
                    trackElement.style.transform = `translateX(${
                        -slideWidth * index
                    }px)`;
                }

                function startAutoScroll() {
                    interval = setInterval(() => {
                        index++;
                        moveToSlide();
                    }, 3000);
                }

                function stopAutoScroll() {
                    clearInterval(interval);
                }

                slider[trackindex].addEventListener("touchstart", (e) => {
                    stopAutoScroll();
                    isDragging = true;
                    startX = e.touches[0].clientX;
                    trackElement.style.transition = "none";
                });

                slider[trackindex].addEventListener("touchmove", (e) => {
                    if (!isDragging) return;
                    currentX = e.touches[0].clientX;
                    const diff = currentX - startX;
                    trackElement.style.transform = `translateX(${
                        -slideWidth * index + diff
                    }px)`;
                });

                slider[trackindex].addEventListener("touchend", () => {
                    isDragging = false;
                    const diff = currentX - startX;

                    if (diff > 100) {
                        // swipe right
                        index--;
                    } else if (diff < -100) {
                        // swipe left
                        index++;
                    }
                    moveToSlide();
                    startAutoScroll();
                });
                trackElement.addEventListener("transitionend", () => {
                    if (index === slides.length + 1) {
                        trackElement.style.transition = "none";
                        index = 1;
                        trackElement.style.transform = `translateX(${
                            -slideWidth * index
                        }px)`;
                    }
                    if (index === 0) {
                        trackElement.style.transition = "none";
                        index = slides.length;
                        trackElement.style.transform = `translateX(${
                            -slideWidth * index
                        }px)`;
                    }
                });
                startAutoScroll();
            }
        });
    } else {
        count = 0;
        box.forEach((item, index) => {
            item.addEventListener("mouseenter", () => {
                resetBox(index);
                count = index;
                clearInterval(runauto);
            });
            item.addEventListener("mouseleave", () => {
                autoplay();
            });
        });
        function autoplay() {
            runauto = setInterval(() => {
                count = ++count % box.length;
                resetBox(count);
            }, 3000);
        }
        function resetBox(index) {
            box.forEach((i) => i.classList.remove("active"));
            box[index].classList.add("active");
        }
    }
}
updateSVG(mq);
// Run on page load
box.forEach((item, index) => {
    item.addEventListener("click", () => {
        gamesection.forEach((section, secindex) => {
            section.classList.remove("d-none");
        });
        gamename.forEach((name, nameindex) => {
            name.innerText = document.getElementById(
                "game-name" + index
            ).innerText;
        });
        gametime = item.dataset.time;
        gameid = item.dataset.id;
    });
});

tabs.forEach((item, index) => {
    item.addEventListener("click", () => {
        tabs.forEach((i, index1) => {
            i.classList.remove("active");
            tabview[index1].classList.remove("active");
        });
        tabs[index].classList.add("active");
        tabview[index].classList.add("active");
    });
});

// number increment decrement
let result = document.getElementById("result");
let inc = document.getElementById("inc");
let dec = document.getElementById("dec");
let value = parseInt(result.value);

inc.addEventListener("click", () => {
    value++;
    result.value = value;
});

dec.addEventListener("click", () => {
    if (value == 0) return;
    value--;
    result.value = value;
});

const btnPredict = document.getElementById("ai-predict-btn");

// function isSortedWithZero(num) {
//     const digits = num
//         .toString()
//         .split("")
//         .map((d) => (d === "0" ? 10 : Number(d)));
//     console.log(digits);
//     for (let i = 0; i < digits.length - 1; i++) {
//         if (digits[i] > digits[i + 1]) return false;
//     }
//     return true;
// }

// btnPredict.addEventListener("click", () => {
//     let value = parseInt(result.value);
//     console.log("id" + gameid + "Time" + gametime);
//     if (
//         value === "" ||
//         value < 100 ||
//         value > 999 ||
//         !isSortedWithZero(value)
//     ) {
//         $(document).ready(function () {
//             Swal.fire({
//                 icon: "error",
//                 title: "Error",
//                 text: "Wrong Open Panna Number",
//                 confirmButtonText: "OK",
//             });
//         });

//         return;
//     }
//     const pannas = generateDailyArray(value, 8);
//     console.log(pannas);
//     const set = (id, val) => {
//         const el = document.getElementById(id);
//         if (el) el.innerText = val;
//     };
//     resultboxs.forEach((el) => {
//         switch (el.id) {
//             case "basicsingle":
//                 el.innerText = sumOfDigitsuser(pannas[0]) % 10;
//                 break;
//             case "basicpair":
//                 el.innerText =
//                     (sumOfDigitsuser(value) % 10) +
//                     "" +
//                     (sumOfDigitsuser(pannas[0]) % 10);
//                 break;
//             case "basicpanna":
//                 el.innerText = pannas[0];
//                 break;
//             case "openpanna":
//                 el.innerText = value;
//                 break;
//             case "closepanna":
//                 el.innerText = pannas[2];
//                 break;
//             case "opensum":
//                 el.innerText = sumOfDigitsuser(value);
//                 break;
//             case "closesum":
//                 el.innerText = sumOfDigitsuser(pannas[2]);
//                 break;
//             case "opensumsingle":
//                 el.innerText = sumOfDigitsuser(value) % 10;
//                 break;
//             case "closesumsingle":
//                 el.innerText = sumOfDigitsuser(pannas[2]) % 10;
//                 break;
//             case "jodi":
//                 const o = sumOfDigitsuser(value) % 10 || 0;
//                 const c = sumOfDigitsuser(pannas[2]) % 10 || 0;
//                 el.innerText = `${o}${c}`;
//                 break;

//             // Hot numbers
//             case "hot-number-3":
//                 el.innerText = pannas[3] % 10;
//                 break;
//             case "hot-number-2":
//                 el.innerText = Math.floor(pannas[3] / 10) % 10;
//                 break;
//             case "hot-number-1":
//                 el.innerText = Math.floor(pannas[3] / 100) % 10;
//                 break;
//             case "hot-single":
//                 el.innerText = Math.floor(pannas[3] / 100);
//                 break;
//             case "hot-pair":
//                 el.innerText =
//                     (sumOfDigitsuser(value) % 10) +
//                     "" +
//                     (sumOfDigitsuser(pannas[3]) % 10);
//                 break;
//             case "hot-panna":
//                 el.innerText = pannas[3];
//                 break;

//             // Cold numbers
//             case "cold-number-3":
//                 el.innerText = pannas[4] % 10;
//                 break;
//             case "cold-number-2":
//                 el.innerText = Math.floor(pannas[4] / 10) % 10;
//                 break;
//             case "cold-number-1":
//                 el.innerText = Math.floor(pannas[4] / 100) % 10;
//                 break;
//             case "cold-single":
//                 el.innerText = Math.floor(pannas[4] / 100);
//                 break;
//             case "cold-pair":
//                 el.innerText =
//                     (sumOfDigitsuser(value) % 10) +
//                     "" +
//                     (sumOfDigitsuser(pannas[4]) % 10);
//                 break;
//             case "cold-panna":
//                 el.innerText = pannas[4];
//                 break;

//             // Final numbers
//             case "finalsingle":
//                 el.innerText = sumOfDigitsuser(pannas[5]) % 10;
//                 break;
//             case "finalpair":
//                 el.innerText =
//                     (sumOfDigitsuser(value) % 10) +
//                     "" +
//                     (sumOfDigitsuser(pannas[5]) % 10);
//                 break;
//             case "finalpanna":
//                 el.innerText = pannas[5];
//                 break;

//             // Predicted open panna
//             case "predictedopenpanna":
//                 el.innerText = pannas[6];
//                 set("open-predicte-number-1", Math.floor(pannas[6] / 100) % 10);
//                 set("open-predicte-number-2", Math.floor(pannas[6] / 10) % 10);
//                 set("open-predicte-number-3", pannas[6] % 10);
//                 set("open-sum-panna", sumOfDigitsuser(pannas[6]));
//                 set("open-total-panna", sumOfDigitsuser(pannas[6]) % 10);
//                 break;

//             // Predicted close panna
//             case "predictedclosepanna":
//                 el.innerText = pannas[7];
//                 set(
//                     "close-predicte-number-1",
//                     Math.floor(pannas[7] / 100) % 10
//                 );
//                 set("close-predicte-number-2", Math.floor(pannas[7] / 10) % 10);
//                 set("close-predicte-number-3", pannas[7] % 10);
//                 set("close-sum-panna", sumOfDigitsuser(pannas[7]));
//                 set("close-total-panna", sumOfDigitsuser(pannas[7]) % 10);
//                 break;

//             // Final results
//             case "final-result-1":
//                 el.innerText = pannas[6];
//                 break;
//             case "final-result-2":
//                 el.innerText = pannas[7];
//                 break;
//             case "final-sum-1":
//                 el.innerText = sumOfDigitsuser(pannas[6]) % 10;
//                 break;
//             case "final-sum-2":
//                 el.innerText = sumOfDigitsuser(pannas[7]) % 10;
//                 break;
//         }
//     });
//     aigamesection.forEach((section) => {
//         section.classList.remove("d-none");
//     });
// });
function sumOfDigitsuser(num) {
    return num
        .toString()
        .split("")
        .reduce((a, b) => a + parseInt(b), 0);
}

// function generateDailyArray(input, length = 8) {
//     const num = Math.abs(parseInt(input, 10) || 0);
//     let digits = num.toString().split("").map(Number);

//     const base = digits.reduce((a, b) => a + b, 0);

//     const today = new Date();
//     const daySeed = today.getDate(); // use day of month as seed (1–31)

//     const arr = [];

//     for (let i = 0; i < length; i++) {
//         // formula: use input, index, and day to make numbers change daily
//         let val =
//             ((base * (i + 3) + digits[i % digits.length] * 7 + daySeed * 5) %
//                 900) +
//             100;

//         val = val
//             .toString()
//             .split("")
//             .map((d) => (d === "0" ? "10" : d))
//             .sort((a, b) => a - b)
//             .map((d) => (d === "10" ? "0" : d))
//             .join("");
//         console.log(val);

//         arr.push(val); // duplicates allowed
//     }
//     return arr;
// }

// // Example usage
// // fetch api in laravel
// btnPredict.addEventListener("click", () => {
//     fetch("/api/game", {
//         method: "POST",
//         headers: { "Content-Type": "application/json" },
//         body: JSON.stringify({ gametime, gameid }),
//     })
//         .then((res) => res.json())
//         .then((data) => console.log(data));
// });

const btn = document.getElementById("customSelectBtn");
const menu = document.getElementById("customSelectMenu");
const icon = btn.querySelector("i");
const options = document.querySelectorAll(".custom-option");
const games = document.querySelectorAll(".game-item");
const noDataMsg = document.querySelectorAll("#noDataMsg");

// // Toggle dropdown
// btn.addEventListener("click", () => {
//     menu.classList.toggle("d-none");
//     icon.classList.toggle("fa-chevron-up");
//     icon.classList.toggle("fa-chevron-down");
// });

// // Filter logic
options.forEach((option) => {
    option.addEventListener("click", () => {
        const selectedText = option.textContent;
        const filterValue = option.getAttribute("data-filter");

        // Update button label
        btn.innerHTML = `${selectedText} <i class="fa-solid fa-chevron-down float-end ms-2"></i>`;
        menu.classList.add("d-none");

        // Filter and track visibility
        let visibleCount = 0;
        games.forEach((game) => {
            if (
                filterValue === "all" ||
                game.getAttribute("data-type") === filterValue
            ) {
                game.style = "display:flex !important";
                visibleCount++;
            } else {
                game.style = "display:none !important";
            }
        });

        // Show “No Data Found” if nothing visible
        if (visibleCount === 0) {
            noDataMsg.forEach((noDataMsgs) => {
                noDataMsgs.classList.remove("d-none");
            });
        } else {
            noDataMsg.forEach((noDataMsgs) => {
                noDataMsgs.classList.add("d-none");
            });
        }
    });
});

// Close dropdown when clicking outside
document.addEventListener("click", (e) => {
    if (!btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add("d-none");
        icon.classList.remove("fa-chevron-up");
        icon.classList.add("fa-chevron-down");
    }
});

// new logic for number prediction

btnPredict.addEventListener("click", () => {
    let value = parseInt(result.value);
    if (value === "" || value > 99) {
        $(document).ready(function () {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Wrong jodi Number",
                confirmButtonText: "OK",
            });
        });

        return;
    }
    value = sumOfDigitsuser(value) % 10;
    dbnumber(value);
    aigamesection.forEach((section) => {
        section.classList.remove("d-none");
    });
});
const resultboxs = document.querySelectorAll(".resultbox");

function dbnumber(usernumber) {
  

    $.ajax({
        url: `/get/number/${usernumber}`,
        method: "GET",
        data: {
            _token: "{{ csrf_token() }}",
        },
        success: (response) => {
            // Validate response structure
            if (
                !response?.three_digit_arr?.[0]?.three_digit_total ||
                !response?.three_digit_arr?.[0]?.three_digit_count
            ) {
                console.error("Invalid response structure:", response);
                alert("Invalid data received from server. Please try again.");
                return;
            }

            // Split the comma-separated strings into arrays
            const pannas =
                response.three_digit_arr[0].three_digit_total.split(",");
            const pannas2 =
                response.three_digit_arr[0].three_digit_count.split(",");

            // Log for debugging
            console.info("pannas:", pannas, "pannas2:", pannas2);

            // Helper function to set element text
            const set = (id, val) => {
                const el = document.getElementById(id);
                if (el) {
                    el.innerText = val;
                } else {
                    console.warn(`Element with ID ${id} not found`);
                }
            };

            // Initialize indices
            let index = Math.floor(Math.random() * pannas.length);
            let index2 = Math.floor(Math.random() * pannas2.length);

            // Process each result box
            resultboxs.forEach((el) => {
                if (!el?.id) {
                    console.warn("Element missing ID:", el);
                    return;
                }

                switch (el.id) {
                    case "basicsingle":
                        el.innerText = sumOfDigitsuser(pannas[index]) % 10;
                        break;
                    case "basicpair":
                        index = Math.floor(Math.random() * pannas.length);
                        index2 = Math.floor(Math.random() * pannas2.length);
                        el.innerText = `${
                            sumOfDigitsuser(pannas2[index2]) % 10
                        }${sumOfDigitsuser(pannas[index]) % 10}`;
                        break;
                    case "basicpanna":
                        el.innerText = pannas[index];
                        break;
                    case "openpanna":
                        index2 = Math.floor(Math.random() * pannas2.length);
                        el.innerText = pannas2[index2];
                        break;
                    case "closepanna":
                        index = Math.floor(Math.random() * pannas.length);
                        el.innerText = pannas[index];
                        break;
                    case "opensum":
                        el.innerText = sumOfDigitsuser(pannas2[index2]);
                        break;
                    case "closesum":
                        el.innerText = sumOfDigitsuser(pannas[index]);
                        break;
                    case "opensumsingle":
                        el.innerText = sumOfDigitsuser(pannas2[index2]) % 10;
                        break;
                    case "closesumsingle":
                        el.innerText = sumOfDigitsuser(pannas[index]) % 10;
                        break;
                    case "jodi":
                        el.innerText = `${
                            sumOfDigitsuser(pannas2[index2]) % 10 || 0
                        }${sumOfDigitsuser(pannas[index]) % 10 || 0}`;
                        break;

                    // Hot numbers
                    case "hot-number-3":
                        el.innerText = pannas[index] % 10;
                        break;
                    case "hot-number-2":
                        el.innerText = Math.floor(pannas[index] / 10) % 10;
                        break;
                    case "hot-number-1":
                        index = Math.floor(Math.random() * pannas.length);
                        el.innerText = Math.floor(pannas[index] / 100) % 10;
                        break;
                    case "hot-single":
                        el.innerText = Math.floor(pannas[index] / 100);
                        break;
                    case "hot-pair":
                        index = Math.floor(Math.random() * pannas.length);
                        index2 = Math.floor(Math.random() * pannas2.length);
                        el.innerText = `${
                            sumOfDigitsuser(pannas2[index2]) % 10
                        }${sumOfDigitsuser(pannas[index]) % 10}`;
                        break;
                    case "hot-panna":
                        el.innerText = pannas[index];
                        break;

                    // Cold numbers
                    case "cold-number-3":
                        el.innerText = pannas2[index2] % 10;
                        break;
                    case "cold-number-2":
                        el.innerText = Math.floor(pannas2[index2] / 10) % 10;
                        break;
                    case "cold-number-1":
                        index2 = Math.floor(Math.random() * pannas2.length);
                        el.innerText = Math.floor(pannas2[index2] / 100) % 10;
                        break;
                    case "cold-single":
                        el.innerText = Math.floor(pannas2[index2] / 100);
                        break;
                    case "cold-pair":
                        index2 = Math.floor(Math.random() * pannas2.length);
                        el.innerText = `${
                            sumOfDigitsuser(pannas2[index2]) % 10
                        }${
                            sumOfDigitsuser(
                                pannas2[
                                    Math.floor(Math.random() * pannas2.length)
                                ]
                            ) % 10
                        }`;
                        break;
                    case "cold-panna":
                        el.innerText = pannas2[index2];
                        break;

                    // Final numbers
                    case "finalsingle":
                        el.innerText = sumOfDigitsuser(pannas[index]) % 10;
                        break;
                    case "finalpair":
                        index = Math.floor(Math.random() * pannas.length);
                        index2 = Math.floor(Math.random() * pannas2.length);
                        el.innerText = `${
                            sumOfDigitsuser(pannas2[index2]) % 10
                        }${sumOfDigitsuser(pannas[index]) % 10}`;
                        break;
                    case "finalpanna":
                        el.innerText = pannas[index];
                        break;

                    // Predicted open panna
                    case "predictedopenpanna":
                        index2 = Math.floor(Math.random() * pannas2.length);
                        el.innerText = pannas2[index2];
                        set(
                            "open-predicte-number-1",
                            Math.floor(pannas2[index2] / 100) % 10
                        );
                        set(
                            "open-predicte-number-2",
                            Math.floor(pannas2[index2] / 10) % 10
                        );
                        set("open-predicte-number-3", pannas2[index2] % 10);
                        set("open-sum-panna", sumOfDigitsuser(pannas2[index2]));
                        set(
                            "open-total-panna",
                            sumOfDigitsuser(pannas2[index2]) % 10
                        );
                        break;

                    // Predicted close panna
                    case "predictedclosepanna":
                        index = Math.floor(Math.random() * pannas.length);
                        el.innerText = pannas[index];
                        set(
                            "close-predicte-number-1",
                            Math.floor(pannas[index] / 100) % 10
                        );
                        set(
                            "close-predicte-number-2",
                            Math.floor(pannas[index] / 10) % 10
                        );
                        set("close-predicte-number-3", pannas[index] % 10);
                        set("close-sum-panna", sumOfDigitsuser(pannas[index]));
                        set(
                            "close-total-panna",
                            sumOfDigitsuser(pannas[index]) % 10
                        );
                        break;

                    // Final results
                    case "final-result-1":
                        el.innerText = pannas2[index2];
                        break;
                    case "final-result-2":
                        el.innerText = pannas[index];
                        break;
                    case "final-sum-1":
                        el.innerText = sumOfDigitsuser(pannas2[index2]) % 10;
                        break;
                    case "final-sum-2":
                        el.innerText = sumOfDigitsuser(pannas[index]) % 10;
                        break;

                    default:
                        console.warn(`Unhandled element ID: ${el.id}`);
                        break;
                }
            });
            var text = response.single_data_arr;

            $("#all_single_number").text(String(text).replace(/,/g, ", "));
            $("#all_jodi_number").text(String(response.double_digit_arr).replace(/,/g, ", "));
            $("#all_count_number").text(
                String(response.three_digit_arr[0].three_digit_count).replace(/,/g, ", ")
            );
            $("#all_total_number").text(
                String(response.three_digit_arr[0].three_digit_total).replace(/,/g , ', ')
            );
        },
        error: (xhr, status, error) => {
            console.error("AJAX error:", status, error);
            alert("An error occurred while fetching data. Please try again.");
        },
    });
}
