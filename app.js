const fuelListDiv = document.querySelector(".fuel-list");
const searchInput = document.getElementById("searchInput");
const fuelTypeFilter = document.getElementById("fuelTypeFilter");
const availabilityFilter = document.getElementById("availabilityFilter");

let stations = [];

// Fetch data - FIXED PATH
fetch("./API/get_stations.php")
    .then(res => res.json())
    .then(data => {
        stations = data;
        renderStations(stations);
    })
    .catch(err => console.error("Error fetching data:", err));

// Render stations
function renderStations(list) {
    fuelListDiv.innerHTML = "";

    if (list.length === 0) {
        fuelListDiv.innerHTML =
            "<p class='col-span-full text-center text-gray-500'>No stations found.</p>";
        return;
    }

    list.forEach(station => {
        const card = document.createElement("div");
        card.className = "bg-white shadow-md rounded p-4 hover:shadow-lg transition";

        card.innerHTML = `
            <h3 class="font-bold text-lg mb-2">
                ${station.station_name} (${station.fuel_type})
            </h3>

            <p class="mb-1"><strong>Price:</strong> ₦${station.price}</p>

            <p class="font-semibold ${
                station.availability === "available"
                    ? "text-green-600"
                    : station.availability === "limited"
                    ? "text-yellow-600"
                    : "text-red-600"
            }">
                ${station.availability.replace("_", " ")}
            </p>

            <p class="mb-1 text-gray-600 text-sm">${station.address}</p>

            <p class="font-medium ${
                station.queue_status === "Busy"
                    ? "text-red-600"
                    : station.queue_status === "Normal"
                    ? "text-yellow-600"
                    : "text-green-600"
            }">
                Queue: ${station.queue_status || "Unknown"}
            </p>

            <button
                class="bg-blue-600 text-white px-3 py-1 rounded mt-2 hover:bg-blue-700"
                onclick="reportQueue(${station.id})">
                Report Queue
            </button>
        `;

        fuelListDiv.appendChild(card);
    });
}

// Filter logic
function filterStations() {
    const searchValue = searchInput.value.toLowerCase();
    const typeValue = fuelTypeFilter.value;
    const availabilityValue = availabilityFilter.value;

    const filtered = stations.filter(station => {
        const matchesName =
            (station.station_name || "").toLowerCase().includes(searchValue);

        const matchesType = typeValue
            ? station.fuel_type.toLowerCase() === typeValue.toLowerCase()
            : true;

        const matchesAvailability = availabilityValue
            ? station.availability === availabilityValue
            : true;

        return matchesName && matchesType && matchesAvailability;
    });

    renderStations(filtered);
}

// Event listeners
searchInput.addEventListener("input", filterStations);
fuelTypeFilter.addEventListener("change", filterStations);
availabilityFilter.addEventListener("change", filterStations);

// Crowdsourcing: report queue
function reportQueue(stationId) {
    const status = prompt("Enter queue status: Busy, Normal, Empty");

    if (status && ["Busy", "Normal", "Empty"].includes(status)) {
        fetch("./API/report_queue.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                id: stationId,
                queue_status: status
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Queue status updated!");

                    // Refresh list - FIXED PATH
                    fetch("./API/get_stations.php")
                        .then(res => res.json())
                        .then(data => {
                            stations = data;
                            renderStations(stations);
                        });
                } else {
                    alert("Failed to update queue status.");
                }
            })
            .catch(err => console.error("Error:", err));
    }
}