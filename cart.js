document.addEventListener("DOMContentLoaded", function () {
    let finalTotalPrice = 0;
  
    const updateFinalTotal = () => {
      finalTotalPrice = 0; 
      document.querySelectorAll(".item").forEach((item) => {
        const priceElement = item.querySelector(".price");
        finalTotalPrice += parseInt(priceElement.textContent, 10);
    });
    document.querySelector('.finalPrice').innerHTML=(finalTotalPrice+finalTotalPrice*0.13)+1000

    document.querySelector('.total').innerHTML=finalTotalPrice

    };
  
    document.querySelectorAll(".item").forEach((item) => {
      const quantityInput = item.querySelector(".noOfItems");
      const priceElement = item.querySelector(".price");
      const unitPrice = parseInt(priceElement.getAttribute("data-unit-price"), 10);
      const dec = item.querySelector(".dec");
      const inc = item.querySelector(".inc");
  
      const updatePrice = () => {
        const quantity = parseInt(quantityInput.value) || 1;
        priceElement.textContent = unitPrice * quantity;
        updateFinalTotal();
      };
  
      inc.addEventListener("click", function () {
        let currentQuantity = parseInt(quantityInput.value) || 1;
        quantityInput.value = currentQuantity + 1;
        updatePrice();
    

      });
  
      dec.addEventListener("click", function () {
        let currentQuantity = parseInt(quantityInput.value) || 1;
        if (currentQuantity > 1) {
          quantityInput.value = currentQuantity - 1;
          updatePrice();


        }
      });
  
      quantityInput.addEventListener("input", function () {
        let currentQuantity = parseInt(quantityInput.value) || 1;
        if (currentQuantity < 1) {
          quantityInput.value = 1;
          currentQuantity = 1;
        }
        updatePrice();
      });
    });
  
    updateFinalTotal();
  });