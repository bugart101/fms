document.addEventListener("DOMContentLoaded", function () {
  const calendarEl = document.getElementById("facility-calendar");

  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: "dayGridMonth",
    height: "auto",
    events: "fetch_events.php",
    eventColor: "#007bff",
    eventTextColor: "#fff",

    // When clicking an event, show popup with details
    eventClick: function (info) {
      const props = info.event.extendedProps;

      const details = `
        <strong>Request Title:</strong> ${info.event.title}<br>
        <strong>Requester:</strong> ${props.requester}<br>
        <strong>Facility:</strong> ${props.facility}<br>
        <strong>Date:</strong> ${info.event.startStr}<br>
        <strong>Time:</strong> ${props.start_time} - ${props.end_time}<br>
        <strong>Description:</strong> ${props.description}
      `;

      // Create modal popup
      const modal = document.createElement("div");
      modal.style.position = "fixed";
      modal.style.top = "0";
      modal.style.left = "0";
      modal.style.width = "100%";
      modal.style.height = "100%";
      modal.style.background = "rgba(0,0,0,0.5)";
      modal.style.display = "flex";
      modal.style.alignItems = "center";
      modal.style.justifyContent = "center";
      modal.style.zIndex = "1000";

      const box = document.createElement("div");
      box.style.background = "#fff";
      box.style.padding = "20px";
      box.style.borderRadius = "12px";
      box.style.width = "400px";
      box.style.boxShadow = "0 4px 10px rgba(0,0,0,0.2)";
      box.innerHTML = `
        <h3 style="margin-top:0;">📋 Request Details</h3>
        <p>${details}</p>
        <button id="closeModalBtn" style="background:#007bff;color:white;border:none;padding:8px 14px;border-radius:6px;cursor:pointer;">Close</button>
      `;

      modal.appendChild(box);
      document.body.appendChild(modal);

      document
        .getElementById("closeModalBtn")
        .addEventListener("click", () => modal.remove());
      modal.addEventListener("click", (e) => {
        if (e.target === modal) modal.remove();
      });
    },

    // Show events for date click
    dateClick(info) {
      const events = calendar
        .getEvents()
        .filter((e) => e.startStr === info.dateStr);
      const message = events.length
        ? `📅 Events on ${info.dateStr}:\n` +
          events.map((e) => `• ${e.title}`).join("\n")
        : `📅 No events on ${info.dateStr}.`;
      alert(message);
    },
  });

  calendar.render();
});
