#include <stdio.h>
int main ()
{int age;
printf( "Please enter your current age:\n " );
scanf( "%d", &age );
if ( age <= 12 ) {
printf( "You are just a kid:\n" );
}
else if ( age < 20 ) {
printf( "B