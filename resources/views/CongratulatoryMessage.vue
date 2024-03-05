<template>
    <div class="congratulatory-message">
      <div class="falling-papers"></div>
      <div class="message">
        <p>تبریک میگم:</p>
        <p>جایزه شما: {{ prize }}</p>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    props: {
      prize: String,
    },
  };
  </script>
  
  <style scoped>
  .congratulatory-message {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: rgba(255, 255, 255, 0.9);
  
    .falling-papers {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('resources/assets/img/confetti.png') repeat;
      animation: falling-papers-animation 4s linear infinite;
    }
  
    .message {
      text-align: center;
      padding: 20px;
      background-color: var(--success-90);
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }
  
    @keyframes falling-papers-animation {
      0% {
        transform: translateY(0);
      }
      100% {
        transform: translateY(100vh);
      }
    }
  }
  </style>
  