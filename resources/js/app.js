function themeAt(now) {
  const hour = now.getHours();
  return hour >= 6 && hour < 18 ? "day" : "night";
}

function msUntilNextSwitch(now) {
  const next = new Date(now.getTime());
  const hour = now.getHours();
  next.setMinutes(0, 0, 0);
  if (hour < 6) next.setHours(6);
  else if (hour < 18) next.setHours(18);
  else {
    next.setDate(next.getDate() + 1);
    next.setHours(6);
  }
  return Math.max(1000, next.getTime() - now.getTime() + 1000);
}

let themeTimer = 0;

function applyTheme(now = new Date()) {
  document.documentElement.dataset.theme = themeAt(now);
  window.clearTimeout(themeTimer);
  themeTimer = window.setTimeout(() => applyTheme(), msUntilNextSwitch(now));
}

applyTheme();
document.addEventListener("visibilitychange", () => {
  if (!document.hidden) applyTheme();
});
