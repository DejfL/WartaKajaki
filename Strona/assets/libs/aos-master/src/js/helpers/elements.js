const createArrayWithElements = function (elements) {
  elements = elements || document.querySelectorAll("[data-aos]");
  return Array.prototype.map.call(elements, (node) => ({ node }));
};

export default createArrayWithElements;
