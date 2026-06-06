const cursos = document.getElementsByClassName("buttons-modal");
const modal = document.getElementById("modal-course")


if (cursos && modal){
    for (const curso of cursos){
        curso.addEventListener('click', (event)=>{
            for (const items of [
                ['Titulo', 'title', 'textContent'],
                ['Descr', 'desc', 'textContent'],
                ['Banner', 'banner', 'src'],
                ['Preco', 'price', 'textContent'],
                ['Nivel', 'nivel', 'textContent']
            ]){
                let varItem = curso.dataset[`curso${items[0]}`];
                const modalItem = document.getElementById(`modal-curso-${items[1]}`)
                
                if (items[0] == 'Preco') varItem = (Number(varItem) <= 0) ? 'Grátis' : `R$${varItem}`

                if (varItem && modalItem) modalItem[items[2]] = varItem;
            }

            const profID = curso.dataset.profId;
            const cursoId = curso.dataset.cursoId;
            const cursoDono = curso.dataset.cursoDono;

            const buttonDelete = document.getElementById("course-button-delete");
            buttonDelete.hidden = cursoDono != 'on';
            buttonDelete.innerHTML = `
            <a href='../scripts/php/deleteCourse.php?curso_id=${cursoId}' 
            class="text-decoration-none text-white">Deletar</a>
            `;
        

            const buttonEdit = document.getElementById("course-button-edit");
            buttonEdit.hidden = cursoDono != 'on';
            buttonEdit.innerHTML = `
                <a href='../pages/courseEdit.php?curso_id=${cursoId}' 
                    class="text-decoration-none text-white">Editar</a>
            `;
        });
    }
}
