<script setup>
defineProps({
  icon: {
    type: [Object, Function],
    required: true,
  },
  title: {
    type: String,
    required: true,
  },
  description: {
    type: String,
    required: true,
  },
})

const emit = defineEmits(['select'])
</script>

<template>
  <button class="category-card" type="button" @click="emit('select', title)">
    <span class="category-icon" aria-hidden="true">
      <component :is="icon" :size="22" :stroke-width="1.8" />
    </span>
    <span class="category-copy">
      <span class="category-title">{{ title }}</span>
      <span class="category-description">{{ description }}</span>
    </span>
    <span class="category-arrow" aria-hidden="true">↗</span>
  </button>
</template>

<style scoped>
.category-card {
  display: flex;
  min-height: 100px;
  align-items: center;
  gap: 16px;
  border: 1px solid var(--color-border);
  border-radius: 16px;
  padding: 18px;
  text-align: left;
  background: #fff;
  cursor: pointer;
  transition:
    border-color 180ms ease,
    box-shadow 180ms ease,
    transform 180ms ease;
}

.category-card:hover {
  transform: translateY(-3px);
  border-color: #cbd9ee;
  box-shadow: var(--shadow-card);
}

.category-icon {
  display: grid;
  width: 48px;
  height: 48px;
  flex: 0 0 auto;
  place-items: center;
  border-radius: 14px;
  color: #2764c5;
  background: #eff6ff;
}

.category-copy {
  display: grid;
  gap: 5px;
}

.category-title {
  color: var(--color-ink);
  font-family: var(--font-heading);
  font-size: 14px;
  font-weight: 800;
}

.category-description {
  color: var(--color-muted);
  font-size: 12px;
}

.category-arrow {
  margin-left: auto;
  color: #98a2b3;
  font-size: 19px;
}
</style>
