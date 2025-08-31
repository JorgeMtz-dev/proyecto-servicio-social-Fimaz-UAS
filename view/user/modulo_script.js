// view/user/modulo_script.js
document.addEventListener('DOMContentLoaded', () => {
    const questionsListDiv = document.getElementById('questions-list');
    const prevPageBtn = document.getElementById('prev-page');
    const nextPageBtn = document.getElementById('next-page');
    const pageInfoSpan = document.getElementById('page-info');
    const submitModuleBtn = document.getElementById('submit-module-btn');
    const userFeedbackDiv = document.getElementById('user-feedback');
    const paginationControlsDiv = document.querySelector('.pagination-controls');

    const preguntasPorPagina = 10;
    let paginaActual = 1;
    let respuestasUsuario = {}; // { id_problema: respuesta_seleccionada_indice_str }
    let currentFeedbackTimeout = null; // Para gestionar el temporizador del mensaje
    let modoRevisionActivo = false; // Nuevo estado para controlar el resaltado de resultados

    // Carga las respuestas del usuario desde localStorage.
    const loadAnswersFromLocalStorage = () => {
        // Siempre se cargan, para que un usuario que recargue la página vea sus respuestas.
        const savedAnswers = localStorage.getItem(`modulo_${ID_MODULO_JS}_respuestas_usuario_${ID_USUARIO_JS}`);
        if (savedAnswers) {
            respuestasUsuario = JSON.parse(savedAnswers);
        }
    };

    // Guarda las respuestas en localStorage, excepto si el módulo ya está completado (modo lectura total).
    const saveAnswersToLocalStorage = () => {
        if (MODULO_YA_COMPLETADO_JS) return;
        localStorage.setItem(`modulo_${ID_MODULO_JS}_respuestas_usuario_${ID_USUARIO_JS}`, JSON.stringify(respuestasUsuario));
    };
    
    function escapeHtml(unsafe) {
        if (unsafe === null || typeof unsafe === 'undefined') return '';
        return unsafe.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    const renderizarPreguntas = () => {
        questionsListDiv.innerHTML = '';
        
        if (!PROBLEMAS_JS || PROBLEMAS_JS.length === 0) {
            questionsListDiv.innerHTML = '<p>Este módulo aún no tiene preguntas.</p>';
            if(paginationControlsDiv) paginationControlsDiv.style.display = 'none';
            if(submitModuleBtn) submitModuleBtn.style.display = 'none';
            return;
        }

        let preguntasAMostrar = PROBLEMAS_JS;
        let esModoLecturaTotal = MODULO_YA_COMPLETADO_JS; // Si el módulo ya estaba completado al entrar

        if (esModoLecturaTotal || modoRevisionActivo) { // Si ya se completó o si se acaba de calificar
            if(paginationControlsDiv) paginationControlsDiv.style.display = 'none';
            if(submitModuleBtn) submitModuleBtn.style.display = 'none';
        } else { // Modo de intento normal
            const totalPaginas = Math.ceil(PROBLEMAS_JS.length / preguntasPorPagina);
            if (paginaActual < 1) paginaActual = 1;
            if (paginaActual > totalPaginas && totalPaginas > 0) paginaActual = totalPaginas;
            const inicio = (paginaActual - 1) * preguntasPorPagina;
            const fin = inicio + preguntasPorPagina;
            preguntasAMostrar = PROBLEMAS_JS.slice(inicio, fin);

            if(paginationControlsDiv) {
                paginationControlsDiv.style.display = 'flex';
                pageInfoSpan.textContent = `Página ${paginaActual} de ${totalPaginas}`;
                prevPageBtn.disabled = paginaActual === 1;
                nextPageBtn.disabled = paginaActual === totalPaginas;
                if(submitModuleBtn) submitModuleBtn.style.display = (paginaActual === totalPaginas && PROBLEMAS_JS.length > 0) ? 'block' : 'none';
            }
        }

        preguntasAMostrar.forEach((problema) => {
            const numeroPregunta = (PROBLEMAS_JS.indexOf(problema) + 1);
            const questionCard = document.createElement('div');
            questionCard.classList.add('question-card');
            
            if (esModoLecturaTotal) {
                questionCard.classList.add('readonly');
            }
            questionCard.dataset.idProblema = problema.id_problema;

            let opcionesHtml = '<ul class="options-list">';
            problema.opciones_array.forEach((opcion, i) => {
                const opcionId = `q${problema.id_problema}_opt${i}`;
                
                // --- LÓGICA DE RESALTADO CORREGIDA ---
                let liClass = '';
                const isChecked = respuestasUsuario[problema.id_problema] === i.toString();
                const esLaRespuestaCorrecta = (i === problema.respuesta_correcta_idx);

                // Aplicar clases de resaltado después de calificar o si el módulo ya estaba completado
                if (modoRevisionActivo || esModoLecturaTotal) {
                    // Si la opción actual es la respuesta correcta, siempre la marcamos.
                    // La clase 'correct-answer' debería tener un estilo verde.
                    if (esLaRespuestaCorrecta) {
                        liClass = 'correct-answer';
                    }
                    
                    // Si el usuario marcó esta opción y NO es la correcta, la marcamos como selección incorrecta.
                    // Esto sobreescribirá la clase si es necesario, pero como una opción no puede ser
                    // correcta e incorrecta a la vez, no hay conflicto.
                    if (isChecked && !esLaRespuestaCorrecta) {
                        liClass = 'incorrect-selection'; // Clase para la respuesta incorrecta (rojo)
                    }
                }
                // --- FIN DE LÓGICA DE RESALTADO ---

                opcionesHtml += `
                    <li class="${liClass}">
                        <input type="radio" id="${opcionId}" name="q_${problema.id_problema}" value="${i}" ${isChecked ? 'checked' : ''} ${esModoLecturaTotal || modoRevisionActivo ? 'disabled' : ''}>
                        <label for="${opcionId}">${escapeHtml(opcion)}</label>
                    </li>
                `;
            });
            opcionesHtml += '</ul>';

            let explicacionHtml = '';
            // Mostrar explicación si el módulo está completado (revisión)
            if (esModoLecturaTotal && problema.explicacion) {
                explicacionHtml = `<div class="explanation">${escapeHtml(problema.explicacion)}</div>`;
            }

            questionCard.innerHTML = `<p class="question-text">${numeroPregunta}. ${escapeHtml(problema.pregunta)}</p>${opcionesHtml}${explicacionHtml}`;
            questionsListDiv.appendChild(questionCard);
        });

        if (!esModoLecturaTotal && !modoRevisionActivo) {
            document.querySelectorAll('.question-card input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', handleOptionChange);
            });
        }
    };

    const handleOptionChange = (event) => {
        const idProblema = event.target.name.split('_')[1];
        respuestasUsuario[idProblema] = event.target.value;
        saveAnswersToLocalStorage();
    };

    if(prevPageBtn) prevPageBtn.addEventListener('click', () => {
        if (paginaActual > 1) {
            paginaActual--;
            renderizarPreguntas();
        }
    });

    if(nextPageBtn) nextPageBtn.addEventListener('click', () => {
        const totalPaginas = Math.ceil(PROBLEMAS_JS.length / preguntasPorPagina);
        if (paginaActual < totalPaginas) {
            paginaActual++;
            renderizarPreguntas();
        }
    });

    if(submitModuleBtn) submitModuleBtn.addEventListener('click', async () => {
        const totalPreguntasModulo = PROBLEMAS_JS.length;
        const totalRespondidas = Object.keys(respuestasUsuario).length;

        if (totalPreguntasModulo > 0 && totalRespondidas < totalPreguntasModulo) {
            showFeedback('Por favor, responde todas las preguntas antes de enviar.', 'error', false);
            return;
        }

        let correctas = 0;
        PROBLEMAS_JS.forEach(problema => {
            const respuestaUsuario = respuestasUsuario[problema.id_problema];
            if (respuestaUsuario !== undefined && parseInt(respuestaUsuario) === problema.respuesta_correcta_idx) correctas++;
        });

        const porcentajeCorrectas = totalPreguntasModulo > 0 ? (correctas / totalPreguntasModulo) * 100 : 0;
        const aprobado = porcentajeCorrectas >= 80;

        submitModuleBtn.disabled = true; 
        showFeedback('Calificando y enviando...', 'info', false);

        try {
            const payload = {
                action: 'evaluarYGuardarProgreso', id_usuario: ID_USUARIO_JS, id_modulo: ID_MODULO_JS,
                respuestas_correctas: correctas, total_preguntas: totalPreguntasModulo, aprobado: aprobado 
            };
            const response = await fetch(BASE_URL_JS + 'controller/progresoController.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload)
            });
            const result = await response.json();

            if (result.success) {
                modoRevisionActivo = true; 
                renderizarPreguntas(); 
                
                if (aprobado) {
                    showFeedback(result.message || `Calificación: ${correctas}/${totalPreguntasModulo} (${porcentajeCorrectas.toFixed(2)}%). ¡Módulo aprobado!`, 'success', false);
                    // Ya no se borra localStorage aquí
                } else { 
                    showFeedback(result.message || `Calificación: ${correctas}/${totalPreguntasModulo} (${porcentajeCorrectas.toFixed(2)}%). No alcanzaste el 80%. Puedes corregir e intentarlo de nuevo.`, 'error', false);
                    modoRevisionActivo = false; 
                    submitModuleBtn.disabled = false;
                }
            } else {
                showFeedback(result.message || 'Error al procesar las respuestas en el servidor.', 'error', true, 5000);
                submitModuleBtn.disabled = false;
            }
        } catch (error) {
            console.error('Error al enviar el módulo:', error);
            showFeedback('Error de conexión al intentar enviar el módulo. Inténtalo de nuevo.', 'error', true, 5000);
            submitModuleBtn.disabled = false;
        }
    });
    
    const showFeedback = (message, type = 'info', autoHide = true, duration = 5000) => {
        if (currentFeedbackTimeout) clearTimeout(currentFeedbackTimeout);
        userFeedbackDiv.textContent = message;
        userFeedbackDiv.className = `feedback-message ${type}`;
        userFeedbackDiv.style.display = 'block';
        if (autoHide) {
            currentFeedbackTimeout = setTimeout(() => { userFeedbackDiv.style.display = 'none'; }, duration);
        }
    };

    loadAnswersFromLocalStorage();
    // Si el módulo ya está completado, se entra en modo de solo lectura desde el principio.
    if (MODULO_YA_COMPLETADO_JS) {
        modoRevisionActivo = true; 
    }
    renderizarPreguntas();
});
