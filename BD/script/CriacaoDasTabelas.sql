create schema social_media;
use social_media;

create table academic_level(
	id_academic_level int auto_increment primary key,
    name_academic_level varchar(100) not null
    );
    
create table gender(
	id_gender int auto_increment primary key,
    name_gender varchar(100) not null
    );
    
create table primary_platform(
	id_primary_platform int auto_increment primary key,
    name_primary_platform varchar(100) not null
    );
    
create table device_type(
	id_device_type int auto_increment primary key,
    name_device_type varchar(100) not null
    );
    
create table social_comparison_frequency(
	id_social_comparison_frequency int auto_increment primary key,
    name_social_comparison_frequency varchar(100) not null
    );
    
create table overall_impact(
	id_overall_impact int auto_increment primary key,
    name_overall_impact varchar(100) not null
    );
    
    
    
create table student(
	id_student varchar(20) primary key,
	academic_level_id int not null,
	device_type_id int not null,
	gender_id int not null,
	social_comparison_frequency_id int not null,
	overall_impact_id int not null,
	age int,
	primary_platform_id int not null,
	daily_usage_hours decimal(4,2),
	weekend_extra_hours decimal(4,2),
	sleep_duration_hours decimal(4,2),
	sleep_quality_score int,
	late_night_usage boolean,
	perceived_stress_score int,
	mental_health_index decimal(5,2),
	academic_performance decimal(4,2),
	

	foreign key (`academic_level_id`) references `academic_level` (`id_academic_level`),
	foreign key (`gender_id`) references `gender` (`id_gender`),
	foreign key (`primary_platform_id`) references `primary_platform` (`id_primary_platform`),
	foreign key (`device_type_id`) references `device_type` (`id_device_type`),
	foreign key (`social_comparison_frequency_id`) references `social_comparison_frequency` (`id_social_comparison_frequency`),
	foreign key (`overall_impact_id`) references `overall_impact` (`id_overall_impact`)
);


