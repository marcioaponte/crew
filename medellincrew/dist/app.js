/******/ (function(modules) { // webpackBootstrap
/******/ 	// The module cache
/******/ 	var installedModules = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/
/******/ 		// Check if module is in cache
/******/ 		if(installedModules[moduleId]) {
/******/ 			return installedModules[moduleId].exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = installedModules[moduleId] = {
/******/ 			i: moduleId,
/******/ 			l: false,
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		modules[moduleId].call(module.exports, module, module.exports, __webpack_require__);
/******/
/******/ 		// Flag the module as loaded
/******/ 		module.l = true;
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/******/
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = modules;
/******/
/******/ 	// expose the module cache
/******/ 	__webpack_require__.c = installedModules;
/******/
/******/ 	// define getter function for harmony exports
/******/ 	__webpack_require__.d = function(exports, name, getter) {
/******/ 		if(!__webpack_require__.o(exports, name)) {
/******/ 			Object.defineProperty(exports, name, { enumerable: true, get: getter });
/******/ 		}
/******/ 	};
/******/
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/
/******/ 	// create a fake namespace object
/******/ 	// mode & 1: value is a module id, require it
/******/ 	// mode & 2: merge all properties of value into the ns
/******/ 	// mode & 4: return value when already ns object
/******/ 	// mode & 8|1: behave like require
/******/ 	__webpack_require__.t = function(value, mode) {
/******/ 		if(mode & 1) value = __webpack_require__(value);
/******/ 		if(mode & 8) return value;
/******/ 		if((mode & 4) && typeof value === 'object' && value && value.__esModule) return value;
/******/ 		var ns = Object.create(null);
/******/ 		__webpack_require__.r(ns);
/******/ 		Object.defineProperty(ns, 'default', { enumerable: true, value: value });
/******/ 		if(mode & 2 && typeof value != 'string') for(var key in value) __webpack_require__.d(ns, key, function(key) { return value[key]; }.bind(null, key));
/******/ 		return ns;
/******/ 	};
/******/
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function getDefault() { return module['default']; } :
/******/ 			function getModuleExports() { return module; };
/******/ 		__webpack_require__.d(getter, 'a', getter);
/******/ 		return getter;
/******/ 	};
/******/
/******/ 	// Object.prototype.hasOwnProperty.call
/******/ 	__webpack_require__.o = function(object, property) { return Object.prototype.hasOwnProperty.call(object, property); };
/******/
/******/ 	// __webpack_public_path__
/******/ 	__webpack_require__.p = "";
/******/
/******/
/******/ 	// Load entry module and return exports
/******/ 	return __webpack_require__(__webpack_require__.s = "./src/js/main.js");
/******/ })
/************************************************************************/
/******/ ({

/***/ "./src/js/main.js":
/*!************************!*\
  !*** ./src/js/main.js ***!
  \************************/
/*! no static exports found */
/***/ (function(module, exports) {

eval("console.log(\"*** JS working ***\");\r\nAOS.init({\r\n  // Global settings:\r\n  startEvent: \"DOMContentLoaded\", // name of the event dispatched on the document, that AOS should initialize on\r\n  disableMutationObserver: false, // disables automatic mutations' detections (advanced)\r\n  delay: 250, // values from 0 to 3000, with step 50ms\r\n  duration: 400, // values from 0 to 3000, with step 50ms\r\n  easing: \"ease-in-out\", // default easing for AOS animations\r\n  once: true, // whether animation should happen only once - while scrolling down\r\n});\r\n\r\nconst accordions = document.querySelectorAll(\".js-accordion-item\");\r\n\r\nconst resetAccordion = (elements) => {\r\n  elements.forEach((elem) => {\r\n    elem.classList.remove(\"is-active\");\r\n  });\r\n};\r\naccordions.forEach((acc) => {\r\n  acc.addEventListener(\"click\", function (e) {\r\n    let state = acc.classList.contains(\"is-active\") ? true : false;\r\n    resetAccordion(accordions);\r\n    if (!state) {\r\n      acc.classList.toggle(\"is-active\");\r\n    }\r\n  });\r\n});\r\n\r\n/* Responsive menu */\r\ndocument.querySelectorAll(\".js-hamburger\").forEach((element) => {\r\n  element.addEventListener(\"click\", (event) => {\r\n    element.classList.toggle(\"is-open\");\r\n    document.querySelector(\".c-menu\").classList.toggle(\"is-active\");\r\n    document.body.classList.toggle(\"is-fixed\");\r\n  });\r\n});\r\n\r\n/* Video component play */\r\ndocument.querySelectorAll(\".js-video-play\").forEach((element) => {\r\n  element.addEventListener(\"click\", (event) => {\r\n    const parent = element.closest(\".js-video-poster\");\r\n    parent.classList.toggle(\"is-hidden\");\r\n  });\r\n});\r\n\r\n/* Card swiper */\r\nif (document.querySelectorAll(\".js-swiper-card\")) {\r\n  console.log(\"swiper js card exist\");\r\n  const swipers = document.querySelectorAll(\".js-swiper-card\");\r\n  swipers.forEach((elem) => {\r\n    setTimeout(() => {\r\n      const swiper = new Swiper(`#${elem.id}`, {\r\n        slidesPerView: 1,\r\n        autoplay: {\r\n          delay: 3000,\r\n          disableOnInteraction: false,\r\n        },\r\n      });\r\n    }, 100);\r\n  });\r\n}\r\n\r\n/* Infinite carousel image */\r\nif (document.querySelectorAll(\".swiper-js-images\")) {\r\n  const swipers = document.querySelectorAll(\".swiper-js-images\");\r\n  swipers.forEach((elem) => {\r\n    setTimeout(() => {\r\n      const swiper = new Swiper(`#${elem.id}`, {\r\n        slidesPerView: \"auto\",\r\n        height: 350,\r\n        spaceBetween: 16,\r\n        loop: true,\r\n        speed: 1000,\r\n        allowTouchMove: false,\r\n        autoplay: {\r\n          delay: 2000,\r\n          disableOnInteraction: false,\r\n        },\r\n      });\r\n    }, 100);\r\n  });\r\n}\r\n\r\n/* Rentals swiper */\r\nif (document.querySelectorAll(\".swiper-js-rentals\")) {\r\n  const swipers = document.querySelectorAll(\".swiper-js-rentals\");\r\n  swipers.forEach((elem) => {\r\n    setTimeout(() => {\r\n      const swiper = new Swiper(`#${elem.id}`, {\r\n        slidesPerView: 1,\r\n        spaceBetween: 16,\r\n        loop: true,\r\n        speed: 250,\r\n        allowTouchMove: true,\r\n        breakpoints: {\r\n          980: {\r\n            slidesPerView: 3,\r\n          },\r\n          680: {\r\n            slidesPerView: 2,\r\n          },\r\n        },\r\n      });\r\n    }, 100);\r\n  });\r\n}\r\n\n\n//# sourceURL=webpack:///./src/js/main.js?");

/***/ })

/******/ });