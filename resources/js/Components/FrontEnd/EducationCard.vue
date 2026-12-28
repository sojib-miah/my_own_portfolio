<template>
  <div class="edu-card transition-all duration-300">
    <span class="year">{{ edu.year }}</span>

    <div class="flex items-center gap-4 mt-3">
      <div class="icon">
        🎓
      </div>

      <div>
        <h3 class="degree">{{ edu.degree }}</h3>
        <p class="institute">{{ edu.institute }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  edu: Object
})
</script>

<style scoped>
.edu-card {
  position: relative;
  padding: 28px 32px;
  border-radius: 16px;
  background: linear-gradient(145deg, #141538, #0a0b25);
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 30px 80px rgba(0,0,0,0.45);
}
.edu-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 60px rgba(139, 92, 246, 0.25);
}
.year {
  position: absolute;
  top: -14px;
  right: 24px;
  padding: 4px 12px;
  font-size: 13px;
  color: #34f5c5;
  background: #0b0c2a;
  border-radius: 999px;
}

.icon {
  width: 44px;
  height: 44px;
  display: grid;
  place-items: center;
  border-radius: 12px;
  background: linear-gradient(135deg, #7c3aed, #4f46e5);
  font-size: 20px;
}

.degree {
  font-size: 18px;
  font-weight: 600;
  color: #ffffff;
}

.institute {
  font-size: 14px;
  color: #cbd5e1;
}
</style>
