// Просмотр 3D-модели экспоната на Three.js (форматы STL, OBJ, FBX и GLB).
// Библиотека лежит в проекте (public/assets/vendor/three), подключается через import map в шаблоне страницы.
//
// Управление: перетаскивание вращает модель; кнопки «+» и «−» или колесо мыши при зажатом Ctrl
// приближают и удаляют. Обычное колесо листает страницу, чтобы холст не «ловил» прокрутку.

function showMessage(root, text) {
    root.replaceChildren();
    var p = document.createElement('p');
    p.className = 'model-viewer-status';
    p.textContent = text;
    root.appendChild(p);
}

// Загрузчики подключаются только для нужного формата
var LOADERS = {
    stl: function () { return import('three/addons/loaders/STLLoader.js').then(function (m) { return new m.STLLoader(); }); },
    obj: function () { return import('three/addons/loaders/OBJLoader.js').then(function (m) { return new m.OBJLoader(); }); },
    glb: function () { return import('three/addons/loaders/GLTFLoader.js').then(function (m) { return new m.GLTFLoader(); }); },
    fbx: function () { return import('three/addons/loaders/FBXLoader.js').then(function (m) { return new m.FBXLoader(); }); }
};

function loadFile(loader, url) {
    return new Promise(function (resolve, reject) {
        loader.load(url, resolve, undefined, reject);
    });
}

async function start(root) {
    var url = root.dataset.modelUrl;
    var format = (root.dataset.modelFormat || '').toLowerCase();

    if (!url || !LOADERS[format]) {
        showMessage(root, 'Формат модели не поддерживается.');
        return;
    }

    var THREE = await import('three');
    var controlsModule = await import('three/addons/controls/OrbitControls.js');
    var loader = await LOADERS[format]();
    var loaded = await loadFile(loader, url);

    var material = function () {
        return new THREE.MeshStandardMaterial({ color: 0xb9b2c9, roughness: 0.45, metalness: 0.05 });
    };

    // STL отдаёт только геометрию, OBJ и FBX отдают готовый объект
    var object;
    if (format === 'stl') {
        object = new THREE.Mesh(loaded, material());
    } else {
        object = format === 'glb' ? loaded.scene : loaded;   // GLB отдаёт сцену внутри результата
        object.traverse(function (child) {
            if (!child.isMesh) { return; }
            if (!child.geometry.attributes.normal) { child.geometry.computeVertexNormals(); }
            if (format === 'obj') { child.material = material(); }   // у FBX остаются собственные материалы
        });
    }

    // Сцена, камера, свет
    var width = root.clientWidth || 640;
    var height = root.clientHeight || 420;
    var scene = new THREE.Scene();
    var camera = new THREE.PerspectiveCamera(40, width / height, 0.01, 1000);
    scene.add(new THREE.HemisphereLight(0xffffff, 0x6a6a7a, 1.6));
    var headlight = new THREE.DirectionalLight(0xffffff, 2.4);
    camera.add(headlight);            // свет едет вместе с камерой, поэтому модель освещена с любой стороны
    scene.add(camera);

    // Модель переносится в центр и вписывается в кадр независимо от своих размеров
    var box = new THREE.Box3().setFromObject(object);
    var size = box.getSize(new THREE.Vector3());
    var center = box.getCenter(new THREE.Vector3());
    var radius = (Math.max(size.x, size.y, size.z) / 2) || 1;
    object.position.sub(center);
    scene.add(object);

    var distance = (radius / Math.sin(THREE.MathUtils.degToRad(camera.fov) / 2)) * 1.15;
    var home = new THREE.Vector3(0.6, 0.4, 0.7).setLength(distance);
    camera.position.copy(home);
    camera.near = distance / 100;
    camera.far = distance * 100;
    camera.updateProjectionMatrix();

    var renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height);
    var canvas = renderer.domElement;
    canvas.style.display = 'block';

    var controls = new controlsModule.OrbitControls(camera, canvas);
    controls.target.set(0, 0, 0);
    controls.enableDamping = true;
    controls.enablePan = false;
    controls.enableZoom = false;          // приближение делаем сами, чтобы не мешать прокрутке страницы
    controls.minDistance = distance * 0.35;
    controls.maxDistance = distance * 3;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 1.5;
    controls.addEventListener('start', function () { controls.autoRotate = false; });
    canvas.style.touchAction = 'pan-y';   // на телефоне вертикальный свайп листает страницу

    function zoom(factor) {
        var offset = camera.position.clone().sub(controls.target);
        var length = THREE.MathUtils.clamp(offset.length() * factor, controls.minDistance, controls.maxDistance);
        camera.position.copy(controls.target).add(offset.setLength(length));
    }

    canvas.addEventListener('wheel', function (event) {
        if (!event.ctrlKey) { return; }
        event.preventDefault();
        controls.autoRotate = false;
        zoom(event.deltaY > 0 ? 1.1 : 0.9);
    }, { passive: false });

    // Интерфейс
    root.replaceChildren(canvas);
    var toolbar = document.createElement('div');
    toolbar.className = 'model-viewer-toolbar';
    [
        ['+', 'Приблизить', function () { zoom(0.8); }],
        ['−', 'Отдалить', function () { zoom(1.25); }],
        ['Сброс', 'Вернуть исходный вид', function () {
            camera.position.copy(home);
            controls.target.set(0, 0, 0);
        }]
    ].forEach(function (item) {
        var button = document.createElement('button');
        button.type = 'button';
        button.textContent = item[0];
        button.setAttribute('aria-label', item[1]);
        button.addEventListener('click', item[2]);
        toolbar.appendChild(button);
    });
    root.appendChild(toolbar);

    // Размер холста следует за размером блока
    new ResizeObserver(function () {
        var w = root.clientWidth;
        var h = root.clientHeight;
        if (w === 0 || h === 0) { return; }
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    }).observe(root);

    // Анимация идёт только пока блок виден на экране (бережём слабый ноутбук)
    var running = false;
    function frame() {
        if (!running) { return; }
        requestAnimationFrame(frame);
        controls.update();
        renderer.render(scene, camera);
    }
    new IntersectionObserver(function (entries) {
        var visible = entries[0].isIntersecting;
        if (visible && !running) { running = true; frame(); }
        if (!visible) { running = false; }
    }).observe(root);
}

// Запуск стоит в самом конце файла: к этому моменту все функции и таблица загрузчиков уже созданы
var container = document.getElementById('model-viewer');

if (container) {
    start(container).catch(function (error) {
        console.error('Не удалось показать 3D-модель:', error);
        showMessage(container, 'Не удалось загрузить 3D-модель. Попробуйте обновить страницу.');
    });
}
