window.addEventListener('load', ()=>{
  let btn = getBtn();

  btn.addEventListener('click', ()=>{
      getElements(btn);
  });
})
function getBtn(){
  return document.querySelector('.random');
}

function getElements(btn){
  //obtenemos el valor del textarea
  let txt = document.querySelector('.txt').value;
  //obtenemos el número de líneas como array
  let spl = txt.split('\n');

  //comenzamos a randomizar
  startRandom(btn, txt, spl);
}

function startRandom(btn, txt, spl){
  //sustituimos el boton de start por stop
  let stop = sustituteBtn(btn);

  //declaramos un intervalo
  let itv = 5000;
  //iniciamos el intervalo
  let interval = setInterval(function(){
      //declaramos dos rng con max
      let rng = randomSplValue(spl);
      let rpg = randomSplValue(spl);

      //intercambiamos variables
      let aux = spl[rpg];
      spl[rpg] = spl[rng];
      spl[rng] = aux;

      let xng = spl.join('\n');
      document.querySelector('.txt').value = xng;
  },10);

  //apagar intervalo
  stop.addEventListener('click', (stop)=>{

      document.body.appendChild(btn);
      clearInterval(interval);
      stop.target.remove();
  });
}

function sustituteBtn(btn){
  btn.remove();
  let stop = document.createElement('button');
      stop.innerHTML='STOP';
  document.body.appendChild(stop);

  return stop;
}

function randomSplValue(spl){
  //Obtener número random con maximo del lng
  var rng = Math.floor(Math.random() * Math.floor(spl.length));
  return parseInt(rng);
}
