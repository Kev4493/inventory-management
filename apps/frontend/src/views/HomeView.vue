<template>
  <div class="card card--offwhite p-8">
    <div class="cardWrapper">
      <div class="cardGreeting">
        <h1>Guten Morgen, Kevin Wagner</h1>
      </div>
      <div class="mt-8 flex gap-8">
        <div class="card card--orange flex-1 p-8">
          <p class="cardHeading">Mitarbeitende</p>
          <p class="cardCounter m-0">10</p>
        </div>
        <div class="card card--pink flex-1 p-8">
          <p class="cardHeading">Inventar-Items</p>
          <p class="cardCounter m-0">10</p>
        </div>
        <div class="card card--yellow flex-1 p-8">
          <p class="cardHeading">zugewiesene Items</p>
          <p class="cardCounter m-0">10</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts"></script>

<style scoped lang="scss">
.card {
  border-radius: 23px;
}

.cardHeading {
  font-weight: 700;
}

.cardCounter {
  font-weight: 700;
  font-size: 3rem;
}

// Card colors:
.card--yellow {
  background: linear-gradient(135deg, #f7d96f 0%, #f3c85c 100%);
}

.card--pink {
  background: linear-gradient(135deg, #f58a93 0%, #ef7d89 100%);
}

.card--orange {
  background: linear-gradient(135deg, #f5a16f 0%, #f29a63 100%);
}

.card--offwhite {
  background: linear-gradient(135deg, #f0e5d8 0%, #e8d9c3 100%);
}
</style>
