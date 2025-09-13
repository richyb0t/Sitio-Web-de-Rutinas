document.addEventListener("DOMContentLoaded", function () {
    const calendar = document.getElementById("calendar");
  
    // Obtener la fecha actual
    const currentDate = new Date();
    const currentDay = currentDate.getDay(); // 0 para Domingo, 1 para Lunes, ..., 6 para Sábado
  
    // Definir las rutinas para cada día
    const rutinas = [
      // Domingo
      [
        { title: "Ejercicio 7", description: "Descripción del ejercicio 7.", equipment: "Bicicleta Estacionaria", intensity: "Baja", level: "Principiante", videoLink: "enlace-al-video-del-ejercicio-7" },
        { title: "Ejercicio 8", description: "Descripción del ejercicio 7.", equipment: "Bicicleta Estacionaria", intensity: "Baja", level: "Principiante", videoLink: "enlace-al-video-del-ejercicio-7" },
        { title: "Ejercicio 8", description: "Descripción del ejercicio 7.", equipment: "Bicicleta Estacionaria", intensity: "Baja", level: "Principiante", videoLink: "enlace-al-video-del-ejercicio-7" },
        
      ],
      // Lunes
      [
        { title: "Ejercicio 1", description: "Descripción del ejercicio 1.", equipment: "Mancuernas, Banco", intensity: "Moderada", level: "Principiante", videoLink: "enlace-al-video-del-ejercicio-1" },
      ],
      // Martes
      [
        { title: "Ejercicio 2", description: "Descripción del ejercicio 2.", equipment: "Barra, Pesas", intensity: "Alta", level: "Intermedio", videoLink: "enlace-al-video-del-ejercicio-2" },
      ],
      // Miércoles
      [
        { title: "Ejercicio 3", description: "Descripción del ejercicio 3.", equipment: "Banda de Resistencia", intensity: "Baja", level: "Principiante", videoLink: "enlace-al-video-del-ejercicio-3" },
      ],
      // Jueves
      [
        { title: "Ejercicio 4", description: "Descripción del ejercicio 4.", equipment: "Pelota de Ejercicios", intensity: "Moderada", level: "Avanzado", videoLink: "enlace-al-video-del-ejercicio-4" },
      ],
      // Viernes
      [
        { title: "Ejercicio 5", description: "Descripción del ejercicio 5.", equipment: "Cuerda de Salto", intensity: "Alta", level: "Intermedio", videoLink: "enlace-al-video-del-ejercicio-5" },
      ],
      // Sábado
      [
        { title: "Ejercicio 6", description: "Descripción del ejercicio 6.", equipment: "Kettlebell", intensity: "Moderada", level: "Intermedio", videoLink: "enlace-al-video-del-ejercicio-6" },
      ],
    ];
  
    // Crear el calendario con las rutinas del día actual
    createCalendar(currentDay);
  
    function createCalendar(day) {
      const dayRoutines = rutinas[day];
      const dayElement = document.createElement("div");
      dayElement.classList.add("day");
      dayElement.innerHTML = `<p>${getDayName(day)}</p>`;
  
      dayRoutines.forEach((routine) => {
        const exerciseElement = createExerciseElement(routine);
        dayElement.appendChild(exerciseElement);
      });
  
      calendar.appendChild(dayElement);
    }
  
    function createExerciseElement(routine) {
      const exerciseElement = document.createElement("div");
      exerciseElement.classList.add("exercise");
      exerciseElement.innerHTML = `
        <h3>${routine.title}</h3>
        <p>${routine.description}</p>
        <p>Equipos: ${routine.equipment}</p>
        <p>Intensidad: ${routine.intensity}</p>
        <p>Nivel: ${routine.level}</p>
        <button class="complete-btn" onclick="completeTask(this)">Completado</button>
        <a href="${routine.videoLink}" target="_blank">Ver Demo</a>
      `;
      return exerciseElement;
    }
  
    function getDayName(day) {
      const daysOfWeek = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
      return daysOfWeek[day];
    }
  });
  
  function completeTask(button) {
    button.textContent = "Completado";
    button.setAttribute("disabled", "true");
  }
