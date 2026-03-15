const fs = require('fs');
const data = JSON.parse(fs.readFileSync('kanz-project/data/intentions.json', 'utf8'));

// Smart Rules Map
const rules = {
  "INT_SLEEP": ["21-04"],
  "INT_WAKEUP": ["05-08"],
  "INT_WUDU": ["04-05", "12-13", "15-16", "18-20"],
  "INT_EATING_DRINKING": ["07-09", "13-15", "20-22"],
  "INT_WORK_JOB": ["08-16"],
  "INT_COMMUTING": ["07-09", "16-18"],
  "INT_SALAH": ["04-05", "12-13", "15-16", "18-20"],
  "INT_QURAN": ["04-06", "18-20"],
  "INT_SOCIAL_MEDIA": ["19-23"],
  // Default fallback for others
};

const updatedData = data.map(cat => {
  if (rules[cat.id]) {
    cat.timeRules = rules[cat.id];
  }
  return cat;
});

fs.writeFileSync('kanz-project/data/intentions.json', JSON.stringify(updatedData, null, 2));
console.log('Time Rules Added!');
