import React from 'react'
import { useNavigate } from 'react-router-dom';
import styles from './dashboard.module.scss'

function DashboardIndex() {
  const navigate = useNavigate();

  //  handler that navigates to the analytics page
  const handleAnalyticsClick = () => {
    navigate('scw-analysis'); 
  };


  return (
    <div className={styles['dashboard-container']}>
      <div className={styles['metric-container']}>
        <div className={styles['grid']}>
          {/* SCW Analysis Metric */}
          <MetricCard
            title="SCW Analysis"
            value="Go"
            unit=""
            onClick={handleAnalyticsClick}
            clickable
          />
          <MetricCard title="Metric Two" value={87} unit="%" />
          <MetricCard title="Metric Three" value={87} unit="%" />
        </div>
      </div>

      <div className={styles['chart-container']}>
        <div className={styles['grid']}>
          <ChartWidget title="Chart One" data={[]} />
          <ChartWidget title="Chart Two" data={[]} />
          <ChartWidget title="Chart Three" data={[]} />
          <ChartWidget title="Chart Four" data={[]} />
          <ChartWidget title="Chart Five" data={[]} />
          <ChartWidget title="Chart Six" data={[]} />
        </div>
      </div>

    </div>
  )
}

function MetricCard({ title, value, unit, onClick, clickable }) {
  return (
    <div
      className={`${styles['metric-card']} ${clickable ? styles['clickable'] : ''}`}
      onClick={clickable ? onClick : undefined}
      title={clickable ? `Go to ${title}` : undefined}
    >
      <h3>{title}</h3>
      <div className={styles['metric-value']}>
        {value} {unit && <span className={styles['unit']}>{unit}</span>}
      </div>
    </div>
  );
}

function ChartWidget({ title, data }) {
  return (
    <div className={styles['chart-card']}>
      <h3>{title}</h3>
      <div className={styles['chart-value']}>
        [Chart goes here] {data}
      </div>
    </div>
  )
}

export default DashboardIndex
